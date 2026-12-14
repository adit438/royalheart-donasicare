<?php

namespace App\Http\Controllers;

use App\Mail\LoginNotificationMail;
use App\Mail\RegistrationPinMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();
            if ($user instanceof User) {
                $this->sendLoginNotificationEmail($user, $request);

                return $this->redirectAfterLogin($user);
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function redirectToGoogle(Request $request): RedirectResponse
    {
        $clientId = (string) config('services.google.client_id');
        $clientSecret = (string) config('services.google.client_secret');

        if ($clientId === '' || $clientSecret === '') {
            return redirect()->route('login')->withErrors([
                'google' => 'GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET belum dikonfigurasi di file .env.',
            ]);
        }

        $nonce = Str::random(24);
        $expiresAt = now()->addMinutes(10)->timestamp;
        $payload = $nonce . '|' . $expiresAt;
        $signature = hash_hmac('sha256', $payload, (string) config('app.key'));
        $state = base64_encode($payload . '|' . $signature);

        $request->session()->put('google_oauth_state', $state);

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => url((string) config('services.google.redirect')),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]);

        return redirect('https://accounts.google.com/o/oauth2/v2/auth?' . $query);
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        $returnedState = (string) $request->query('state');
        $expectedState = (string) $request->session()->pull('google_oauth_state');

        if (!$this->isValidGoogleState($returnedState, $expectedState)) {
            return redirect()->route('login')->withErrors([
                'google' => 'Sesi login Google tidak valid. Silakan coba lagi.',
            ]);
        }

        $code = (string) $request->query('code');
        if (empty($code)) {
            return redirect()->route('login')->withErrors([
                'google' => 'Otorisasi Google dibatalkan atau gagal.',
            ]);
        }

        $tokenResponse = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'code' => $code,
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'redirect_uri' => url((string) config('services.google.redirect')),
            'grant_type' => 'authorization_code',
        ]);

        if (!$tokenResponse->successful()) {
            return redirect()->route('login')->withErrors([
                'google' => 'Gagal mengambil token dari Google.',
            ]);
        }

        $userResponse = Http::withToken((string) $tokenResponse->json('access_token'))
            ->get('https://www.googleapis.com/oauth2/v2/userinfo');

        if (!$userResponse->successful()) {
            return redirect()->route('login')->withErrors([
                'google' => 'Gagal mengambil profil akun Google.',
            ]);
        }

        $googleUser = $userResponse->json();

        return $this->loginOrCreateGoogleUser(
            request: $request,
            googleId: (string) ($googleUser['id'] ?? ''),
            email: (string) ($googleUser['email'] ?? ''),
            name: (string) ($googleUser['name'] ?? 'Pengguna Google'),
        );
    }

    // Form pendaftaran langsung (default: donatur)
    public function showRegisterForm(string $role = 'donatur'): View
    {
        abort_unless(in_array($role, ['donatur', 'admin'], true), 404);

        return view('auth.register', compact('role'));
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'min:6', 'confirmed'],
            'role'     => ['required', 'in:donatur,admin'],
        ]);

        $email = strtolower(trim($data['email']));
        $pin = $this->generatePin();

        DB::table('email_verification_pins')->where('email', $email)->delete();
        DB::table('email_verification_pins')->insert([
            'email' => $email,
            'name' => $data['name'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'pin' => $pin,
            'expires_at' => now()->addMinutes(10),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $mailResult = $this->sendPinEmail($email, $data['name'], $pin);

        $request->session()->put('pending_register_email', $email);

        if (!$mailResult['sent']) {
            return redirect()
                ->route('register.verify-pin')
                ->withErrors(['pin' => 'Gagal mengirim PIN ke email: ' . ($mailResult['error'] ?? 'Periksa konfigurasi MAIL_* di .env')]);
        }

        return redirect()
            ->route('register.verify-pin')
            ->with('status', "Kode PIN 6 digit telah dikirim ke email {$email}. Silakan masukkan PIN untuk mengaktifkan akun Anda.");
    }

    public function showVerifyPinForm(Request $request): View|RedirectResponse
    {
        $email = (string) $request->session()->get('pending_register_email');
        if ($email === '') {
            return redirect()->route('register')->withErrors([
                'email' => 'Silakan isi formulir pendaftaran terlebih dahulu.',
            ]);
        }

        return view('auth.verify-pin', compact('email'));
    }

    public function verifyPin(Request $request): RedirectResponse
    {
        $email = (string) $request->session()->get('pending_register_email');
        if ($email === '') {
            return redirect()->route('register')->withErrors([
                'email' => 'Sesi pendaftaran tidak ditemukan. Silakan daftar ulang.',
            ]);
        }

        $validated = $request->validate([
            'pin' => ['required', 'digits:6'],
        ], [
            'pin.required' => 'Kode PIN wajib diisi.',
            'pin.digits' => 'Kode PIN harus berupa 6 digit angka.',
        ]);

        $record = DB::table('email_verification_pins')
            ->where('email', $email)
            ->where('pin', $validated['pin'])
            ->first();

        if (!$record) {
            return back()->withErrors([
                'pin' => 'Kode PIN yang Anda masukkan salah.',
            ]);
        }

        if (now()->greaterThan($record->expires_at)) {
            return back()->withErrors([
                'pin' => 'Kode PIN sudah kedaluwarsa. Silakan kirim ulang PIN baru.',
            ]);
        }

        if (User::where('email', $email)->exists()) {
            DB::table('email_verification_pins')->where('email', $email)->delete();
            $request->session()->forget('pending_register_email');

            return redirect()->route('login')->withErrors([
                'email' => 'Email sudah terdaftar. Silakan masuk dengan akun Anda.',
            ]);
        }

        $user = User::create([
            'name' => $record->name,
            'email' => $record->email,
            'password' => $record->password,
            'role' => $record->role,
            'email_verified_at' => now(),
        ]);

        DB::table('email_verification_pins')->where('email', $email)->delete();
        $request->session()->forget('pending_register_email');

        Auth::login($user);
        $request->session()->regenerate();
        $this->sendLoginNotificationEmail($user, $request);

        return $this->redirectAfterLogin($user);
    }

    public function resendPin(Request $request): RedirectResponse
    {
        $email = (string) $request->session()->get('pending_register_email');
        if ($email === '') {
            return redirect()->route('register');
        }

        $record = DB::table('email_verification_pins')->where('email', $email)->first();
        if (!$record) {
            return redirect()->route('register')->withErrors([
                'email' => 'Data pendaftaran tidak ditemukan. Silakan daftar kembali.',
            ]);
        }

        $pin = $this->generatePin();

        DB::table('email_verification_pins')
            ->where('email', $email)
            ->update([
                'pin' => $pin,
                'expires_at' => now()->addMinutes(10),
                'updated_at' => now(),
            ]);

        $mailResult = $this->sendPinEmail($email, $record->name, $pin);

        if (!$mailResult['sent']) {
            return back()->withErrors([
                'pin' => 'Gagal mengirim ulang PIN ke email: ' . ($mailResult['error'] ?? 'Periksa konfigurasi MAIL_* di .env'),
            ]);
        }

        return back()->with('status', "Kode PIN baru telah dikirim ulang ke email {$email}.");
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function loginOrCreateGoogleUser(
        Request $request,
        string $googleId,
        string $email,
        string $name,
        string $defaultRole = 'donatur',
    ): RedirectResponse {
        $user = User::where('google_id', $googleId)
            ->orWhere('email', $email)
            ->first();

        if (!$user) {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'google_id' => $googleId,
                'password' => Hash::make(Str::random(32)),
                'role' => $defaultRole,
                'email_verified_at' => now(),
            ]);
        } elseif (empty($user->google_id)) {
            $user->update([
                'google_id' => $googleId,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();
        $this->sendLoginNotificationEmail($user, $request);

        return $this->redirectAfterLogin($user);
    }

    private function redirectAfterLogin(User $user): RedirectResponse
    {
        return match ($user->role) {
            'admin' => redirect()->intended(route('dashboard')),
            default => redirect()->intended(route('donate')),
        };
    }

    private function isValidGoogleState(string $returnedState, string $expectedSessionState): bool
    {
        if ($returnedState === '') {
            return false;
        }

        if ($expectedSessionState !== '' && hash_equals($expectedSessionState, $returnedState)) {
            return true;
        }

        $decoded = base64_decode($returnedState, true);
        if (!is_string($decoded)) {
            return false;
        }

        $parts = explode('|', $decoded);
        if (count($parts) !== 3) {
            return false;
        }

        [$nonce, $expiresAt, $signature] = $parts;
        if (!ctype_digit($expiresAt) || now()->timestamp > (int) $expiresAt) {
            return false;
        }

        $expectedSignature = hash_hmac('sha256', $nonce . '|' . $expiresAt, (string) config('app.key'));

        return hash_equals($expectedSignature, $signature);
    }

    private function generatePin(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * @return array{sent: bool, error: ?string}
     */
    private function sendPinEmail(string $email, string $name, string $pin): array
    {
        try {
            Mail::to($email)->send(new RegistrationPinMail($name, $pin, 10));

            return ['sent' => true, 'error' => null];
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim PIN pendaftaran ke email via Resend', [
                'email' => $email,
                'error' => $e->getMessage(),
            ]);

            return ['sent' => false, 'error' => $e->getMessage()];
        }
    }

    private function sendLoginNotificationEmail(User $user, Request $request): void
    {
        if (empty($user->email)) {
            return;
        }

        try {
            Mail::to($user->email)->send(new LoginNotificationMail(
                user: $user,
                ipAddress: (string) ($request->ip() ?? '127.0.0.1'),
                userAgent: (string) ($request->userAgent() ?? 'Unknown Browser'),
                loginAt: now()->format('d M Y, H:i:s') . ' WIB',
            ));
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim notifikasi login via Resend', [
                'email' => $user->email,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
