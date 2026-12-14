<?php

namespace App\Http\Controllers;

use App\Models\AdminActivity;
use App\Models\Campaign;
use App\Models\Donation;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DonateController extends Controller
{
    public function __construct(private readonly MidtransService $midtransService)
    {
    }
    public function index(Request $request)
    {
        $campaigns = Campaign::where('status', 'active')->get();
        $selectedCampaignId = $request->query('campaign');
        $selectedCampaign = $selectedCampaignId ? Campaign::find($selectedCampaignId) : null;

        return view('landing.donate', compact('campaigns', 'selectedCampaign'));
    }

    public function store(Request $request)
    {
        if ($request->filled('amount') && !is_numeric($request->input('amount'))) {
            $cleanedAmount = preg_replace('/[^0-9]/', '', (string) $request->input('amount'));
            $request->merge([
                'amount' => $cleanedAmount !== '' ? (int) $cleanedAmount : null,
            ]);
        }

        $validated = $request->validate([
            'campaign_id'    => 'nullable|exists:campaigns,id',
            'donor_name'     => 'required|string|max:255',
            'donor_email'    => 'required|email|max:255',
            'donor_phone'    => 'nullable|string|max:50',
            'amount'         => 'required|numeric|min:10000',
            'payment_method' => 'required|string|max:100',
            'message'        => 'nullable|string',
            'is_anonymous'   => 'nullable|boolean',
        ], [
            'donor_email.required' => 'Alamat email wajib diisi untuk pengiriman nota/resi pembayaran.',
            'donor_email.email'    => 'Format alamat email tidak valid.',
            'amount.required'      => 'Nominal donasi wajib diisi.',
            'amount.numeric'       => 'Nominal donasi harus berupa angka.',
            'amount.min'           => 'Minimal donasi adalah Rp 10.000.',
        ]);

        $code = 'DNC-' . date('Ymd') . '-' . strtoupper(Str::random(6));

        $donation = Donation::create([
            'donation_code'               => $code,
            'midtrans_order_id'           => $code,
            'campaign_id'                 => $validated['campaign_id'] ?? null,
            'donor_name'                  => $validated['donor_name'],
            'donor_email'                 => $validated['donor_email'],
            'donor_phone'                 => $validated['donor_phone'] ?? null,
            'amount'                      => (int) $validated['amount'],
            'payment_method'              => $validated['payment_method'],
            'midtrans_transaction_status' => 'pending',
            'status'                      => 'pending',
            'message'                     => $validated['message'] ?? null,
            'is_anonymous'                => $request->boolean('is_anonymous'),
        ]);

        try {
            $snap = $this->midtransService->createSnapTransaction($donation);
        } catch (\Throwable $e) {
            $donation->delete();

            return back()
                ->withInput()
                ->withErrors(['midtrans' => $e->getMessage()]);
        }

        if (!empty($snap['redirect_url'])) {
            return redirect()->away($snap['redirect_url']);
        }

        return redirect()->route('donate.checkout', $donation->donation_code);
    }

    public function checkout(string $code): View|RedirectResponse
    {
        $donation = Donation::with('campaign')->where('donation_code', $code)->firstOrFail();

        if ($donation->status === 'verified') {
            return redirect()->route('donate.receipt', $donation->donation_code);
        }

        if (empty($donation->midtrans_snap_token)) {
            $this->midtransService->createSnapTransaction($donation);
            $donation->refresh();
        }

        $this->midtransService->expireIfOverdue($donation);
        $donation->refresh();

        $clientKey = (string) config('midtrans.client_key');

        return view('landing.donate-checkout', compact('donation', 'clientKey'));
    }

    public function checkStatus(string $code): JsonResponse
    {
        $donation = Donation::where('donation_code', $code)->firstOrFail();

        if ($donation->status === 'pending' && !$this->midtransService->expireIfOverdue($donation)) {
            $this->midtransService->syncTransactionStatus($donation);
        }

        $donation->refresh();

        return response()->json([
            'status' => $donation->status,
            'midtrans_transaction_status' => $donation->midtrans_transaction_status,
            'expires_at' => $donation->expires_at?->toIso8601String(),
            'receipt_url' => $donation->status === 'verified' ? route('donate.receipt', $donation->donation_code) : null,
        ]);
    }

    public function syncMidtransStatus(string $code): RedirectResponse
    {
        $donation = Donation::with('campaign')->where('donation_code', $code)->firstOrFail();

        if ($this->midtransService->expireIfOverdue($donation) || $donation->status === 'rejected') {
            return redirect()
                ->route('donate.checkout', $donation->donation_code)
                ->with('error', 'Pembayaran gagal otomatis karena telah melewati batas waktu 5 menit.');
        }

        $this->midtransService->syncTransactionStatus($donation);
        $donation->refresh();

        if ($donation->status === 'verified') {
            return redirect()
                ->route('donate.receipt', $donation->donation_code)
                ->with('success', 'Pembayaran Midtrans Sandbox berhasil! Nota / resi resmi telah dikirim ke email ' . $donation->donor_email . '.');
        }

        if ($donation->status === 'rejected') {
            return redirect()
                ->route('donate.checkout', $donation->donation_code)
                ->with('error', 'Status pembayaran Midtrans: ' . strtoupper((string) $donation->midtrans_transaction_status));
        }

        return redirect()
            ->route('donate.checkout', $donation->donation_code)
            ->with('info', 'Status pembayaran di Midtrans Sandbox masih PENDING. Silakan selesaikan pembayaran pada popup Midtrans.');
    }

    public function receipt(string $code): View|RedirectResponse
    {
        $donation = Donation::with('campaign')->where('donation_code', $code)->firstOrFail();

        if ($donation->status === 'pending' && !$this->midtransService->expireIfOverdue($donation)) {
            $this->midtransService->syncTransactionStatus($donation);
            $donation->refresh();
        }

        if ($donation->status !== 'verified') {
            return redirect()
                ->route('donate.checkout', $donation->donation_code)
                ->with('info', 'Selesaikan pembayaran Midtrans terlebih dahulu untuk melihat resi.');
        }

        return view('landing.donate-receipt', compact('donation'));
    }

    public function midtransCallback(Request $request): JsonResponse
    {
        $payload = $request->all();

        if (!$this->midtransService->verifySignature($payload)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $orderId = (string) ($payload['order_id'] ?? '');
        $transactionStatus = (string) ($payload['transaction_status'] ?? 'pending');

        $donation = Donation::where('midtrans_order_id', $orderId)
            ->orWhere('donation_code', $orderId)
            ->first();

        if (!$donation) {
            return response()->json(['message' => 'Donation not found'], 404);
        }

        $this->midtransService->handleTransactionStatus($donation, $transactionStatus, $payload);

        return response()->json(['message' => 'OK']);
    }

    public function adminDonations(Request $request)
    {
        $query = Donation::with('campaign')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('campaign_id')) {
            $query->where('campaign_id', $request->campaign_id);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('donation_code', 'like', "%{$s}%")
                    ->orWhere('donor_name', 'like', "%{$s}%")
                    ->orWhere('donor_email', 'like', "%{$s}%")
                    ->orWhereHas('campaign', function ($cq) use ($s) {
                        $cq->where('title', 'like', "%{$s}%");
                    });
            });
        }

        $donations = $query->paginate(15)->withQueryString();
        $totalAmount = Donation::where('status', 'verified')->sum('amount');
        $pendingCount = Donation::where('status', 'pending')->count();
        $campaigns = Campaign::all();

        return view('admin.donations', compact('donations', 'totalAmount', 'pendingCount', 'campaigns'));
    }

    public function adminDonationDetail($id)
    {
        $donation = Donation::with(['campaign', 'verifier'])->findOrFail($id);
        return response()->json($donation);
    }

    public function show($id)
    {
        return $this->adminDonationDetail($id);
    }

    public function adminDonors(Request $request)
    {
        $query = Donation::select(
            'donor_name',
            'donor_email',
            'donor_phone',
            DB::raw('COUNT(id) as total_donations'),
            DB::raw('SUM(amount) as total_amount'),
            DB::raw('MAX(created_at) as last_donation_at')
        )
            ->where('status', 'verified')
            ->groupBy('donor_name', 'donor_email', 'donor_phone')
            ->orderByDesc('total_amount');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('donor_name', 'like', "%{$s}%")
                    ->orWhere('donor_email', 'like', "%{$s}%")
                    ->orWhere('donor_phone', 'like', "%{$s}%");
            });
        }

        $donors = $query->paginate(15)->withQueryString();

        return view('admin.donors', compact('donors'));
    }

    public function donors(Request $request)
    {
        return $this->adminDonors($request);
    }

    public function adminTransactions(Request $request)
    {
        $query = Donation::with('campaign')->latest();

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transactions = $query->paginate(15)->withQueryString();
        $sumVerified = Donation::where('status', 'verified')->sum('amount');

        return view('admin.transactions', compact('transactions', 'sumVerified'));
    }

    public function history(Request $request)
    {
        return $this->adminTransactions($request);
    }

    public function adminVerifications(Request $request)
    {
        $this->midtransService->expireAllOverdue();

        $query = Donation::with('campaign')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('donation_code', 'like', "%{$s}%")
                    ->orWhere('midtrans_order_id', 'like', "%{$s}%")
                    ->orWhere('receipt_number', 'like', "%{$s}%")
                    ->orWhere('donor_name', 'like', "%{$s}%");
            });
        }

        $pendingDonations = $query->paginate(15)->withQueryString();
        $totalSettlement = Donation::where('status', 'verified')->count();
        $totalPending = Donation::where('status', 'pending')->count();
        $totalFailed = Donation::where('status', 'rejected')->count();
        $isProduction = (bool) config('midtrans.is_production', false);

        return view('admin.verifications', compact(
            'pendingDonations',
            'totalSettlement',
            'totalPending',
            'totalFailed',
            'isProduction'
        ));
    }

    public function verifyIndex(Request $request)
    {
        return $this->adminVerifications($request);
    }

    public function verifyPayment(Request $request, $id)
    {
        $donation = Donation::findOrFail($id);
        $action = $request->input('action', 'verify');

        if ($action === 'verify') {
            $this->midtransService->syncTransactionStatus($donation);
            $donation->refresh();

            if ($donation->status === 'verified') {
                return back()->with('success', "Status Midtrans {$donation->donation_code} telah LUNAS (Settlement) dan resi telah dikirim ke email donatur!");
            }

            return back()->with('info', "Status terbaru di Midtrans untuk {$donation->donation_code}: " . strtoupper((string) $donation->midtrans_transaction_status));
        }

        if ($action === 'reject') {
            $reason = $request->input('reason', 'Transaksi Midtrans expired / dibatalkan');

            $this->midtransService->handleTransactionStatus($donation, 'expire', [
                'order_id' => $donation->midtrans_order_id ?: $donation->donation_code,
                'transaction_status' => 'expire',
                'reason' => $reason,
            ]);

            AdminActivity::log(
                'Pembayaran Midtrans Expired/Dibatalkan',
                "Menandai transaksi {$donation->donation_code} gagal/expired: {$reason}",
                'Midtrans Payment'
            );

            return back()->with('info', "Transaksi {$donation->donation_code} ditandai gagal / expired.");
        }

        return back();
    }

    public function resendReceipt($id): RedirectResponse
    {
        $donation = Donation::findOrFail($id);

        if ($donation->status !== 'verified') {
            return back()->with('info', 'Resi hanya dapat dikirim untuk transaksi yang sudah lunas (Settlement).');
        }

        $sent = $this->midtransService->sendReceiptEmail($donation);

        if ($sent) {
            return back()->with('success', "Nota/resi {$donation->receipt_number} berhasil dikirim ulang ke {$donation->donor_email}.");
        }

        return back()->with('info', 'Email donatur kosong atau gagal mengirim email resi.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,verified,rejected',
        ]);

        $donation = Donation::findOrFail($id);
        $oldStatus = $donation->status;
        $newStatus = $request->status;

        DB::transaction(function () use ($donation, $oldStatus, $newStatus) {
            $donation->status = $newStatus;
            if ($newStatus === 'verified' && $oldStatus !== 'verified') {
                $donation->verified_at = now();
                $donation->verified_by = auth()->id() ?? 1;
                if ($donation->campaign_id) {
                    Campaign::where('id', $donation->campaign_id)->increment('collected_amount', $donation->amount);
                }
            } elseif ($oldStatus === 'verified' && $newStatus !== 'verified') {
                if ($donation->campaign_id) {
                    $campaign = Campaign::find($donation->campaign_id);
                    if ($campaign) {
                        $campaign->decrement('collected_amount', min($donation->amount, $campaign->collected_amount));
                    }
                }
            }
            $donation->save();

            AdminActivity::log(
                'Update Status Donasi',
                "Mengubah status donasi {$donation->donation_code} menjadi {$newStatus}",
                'Donasi'
            );
        });

        return back()->with('success', 'Status donasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $donation = Donation::findOrFail($id);

        DB::transaction(function () use ($donation) {
            if ($donation->status === 'verified' && $donation->campaign_id) {
                $campaign = Campaign::find($donation->campaign_id);
                if ($campaign) {
                    $campaign->decrement('collected_amount', min($donation->amount, $campaign->collected_amount));
                }
            }
            $code = $donation->donation_code;
            $donation->delete();

            AdminActivity::log(
                'Hapus Donasi',
                "Menghapus data donasi {$code}",
                'Donasi'
            );
        });

        return back()->with('success', 'Data donasi berhasil dihapus.');
    }
}