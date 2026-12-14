<?php

namespace Tests\Feature;

use App\Mail\LoginNotificationMail;
use App\Mail\RegistrationPinMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class GoogleAuthAndPinRegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_with_email_and_password_and_receive_notification(): void
    {
        Mail::fake();

        User::factory()->create([
            'email' => 'donatur@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'donatur',
        ]);

        $loginPage = $this->get(route('login'));
        $loginPage->assertOk();
        $loginPage->assertSee('Masuk');
        $loginPage->assertSee('Masuk dengan Google');

        $response = $this->post('/login', [
            'email' => 'donatur@example.com',
            'password' => 'secret123',
        ]);
        $response->assertRedirect(route('donate'));

        $this->assertAuthenticated();

        Mail::assertSent(LoginNotificationMail::class, function (LoginNotificationMail $mail): bool {
            return $mail->hasTo('donatur@example.com');
        });
    }

    public function test_user_can_login_with_real_google_oauth(): void
    {
        Mail::fake();

        config([
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect' => '/auth/google/callback',
        ]);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'google-access-token',
            ], 200),
            'https://www.googleapis.com/oauth2/v2/userinfo' => Http::response([
                'id' => 'google-uid-999',
                'email' => 'rina@gmail.com',
                'name' => 'Rina Google',
            ], 200),
        ]);

        $redirectResponse = $this->get(route('auth.google'));
        $redirectResponse->assertRedirect();
        $this->assertStringContainsString('https://accounts.google.com/o/oauth2/v2/auth', $redirectResponse->headers->get('Location'));

        $state = session('google_oauth_state');

        $callbackResponse = $this->get(route('auth.google.callback', [
            'state' => $state,
            'code' => 'google-auth-code-123',
        ]));
        $callbackResponse->assertRedirect(route('donate'));

        $this->assertAuthenticated();
        $user = User::where('email', 'rina@gmail.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('google-uid-999', $user->google_id);

        Mail::assertSent(LoginNotificationMail::class, function (LoginNotificationMail $mail): bool {
            return $mail->hasTo('rina@gmail.com');
        });
    }

    public function test_registration_sends_pin_to_email_and_verifies_before_creating_account(): void
    {
        Mail::fake();

        $registerResponse = $this->post(route('register.submit'), [
            'name' => 'Dewi Lestari',
            'email' => 'dewi@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'donatur',
        ]);

        $registerResponse->assertRedirect(route('register.verify-pin'));
        $this->assertDatabaseMissing('users', ['email' => 'dewi@example.com']);

        $pinRecord = DB::table('email_verification_pins')->where('email', 'dewi@example.com')->first();
        $this->assertNotNull($pinRecord);
        $this->assertSame(6, strlen($pinRecord->pin));

        Mail::assertSent(RegistrationPinMail::class, function (RegistrationPinMail $mail) use ($pinRecord): bool {
            return $mail->hasTo('dewi@example.com') && $mail->pin === $pinRecord->pin;
        });

        $wrongPin = $this->post(route('register.verify-pin.submit'), [
            'pin' => '000000',
        ]);
        if ($pinRecord->pin !== '000000') {
            $wrongPin->assertSessionHasErrors('pin');
            $this->assertGuest();
        }

        $verifyResponse = $this->post(route('register.verify-pin.submit'), [
            'pin' => $pinRecord->pin,
        ]);
        $verifyResponse->assertRedirect(route('donate'));

        $this->assertAuthenticated();
        $user = User::where('email', 'dewi@example.com')->first();
        $this->assertNotNull($user);
        $this->assertNotNull($user->email_verified_at);
        $this->assertDatabaseMissing('email_verification_pins', ['email' => 'dewi@example.com']);

        Mail::assertSent(LoginNotificationMail::class, function (LoginNotificationMail $mail): bool {
            return $mail->hasTo('dewi@example.com');
        });
    }

    public function test_user_can_resend_registration_pin(): void
    {
        Mail::fake();

        $this->post(route('register.submit'), [
            'name' => 'Eko Prasetyo',
            'email' => 'eko@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'donatur',
        ]);

        $resendResponse = $this->post(route('register.resend-pin'));
        $resendResponse->assertRedirect();

        Mail::assertSent(RegistrationPinMail::class, 2);
    }
}
