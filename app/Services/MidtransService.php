<?php

namespace App\Services;

use App\Mail\DonationReceiptMail;
use App\Models\AdminActivity;
use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class MidtransService
{
    /**
     * Create a real Midtrans Snap transaction (Sandbox or Production).
     *
     * @return array{snap_token: string, order_id: string, redirect_url: string|null, payment_channel: string}
     */
    public function createSnapTransaction(Donation $donation): array
    {
        $serverKey = (string) config('midtrans.server_key');
        $clientKey = (string) config('midtrans.client_key');

        if ($serverKey === '' || $clientKey === '') {
            throw new \RuntimeException('MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY belum dikonfigurasi di file .env.');
        }

        $orderId = $donation->midtrans_order_id ?: $donation->donation_code;
        $channel = $this->resolvePaymentChannel($donation->payment_method);

        $baseUrl = config('midtrans.is_production')
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) $donation->amount,
            ],
            'customer_details' => [
                'first_name' => $donation->donor_name,
                'email' => $donation->donor_email ?: 'donor@DonasiCare.local',
                'phone' => $donation->donor_phone ?: '081234567890',
            ],
            'item_details' => [
                [
                    'id' => (string) ($donation->campaign_id ?? 'GENERAL'),
                    'price' => (int) $donation->amount,
                    'quantity' => 1,
                    'name' => Str::limit($donation->campaign->title ?? 'Donasi Umum DonasiCare', 45, '...'),
                ],
            ],
            'enabled_payments' => $this->resolveEnabledPayments($donation->payment_method),
            'expiry' => [
                'unit' => 'minutes',
                'duration' => 5,
            ],
            'callbacks' => [
                'finish' => route('donate.receipt', $donation->donation_code),
            ],
        ];

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->post($baseUrl, $payload);

        if (!$response->successful()) {
            Log::error('Midtrans Sandbox Snap API error', [
                'order_id' => $orderId,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            throw new \RuntimeException('Gagal membuat transaksi Midtrans Sandbox: ' . ($response->json('error_messages.0') ?? $response->body()));
        }

        $snapToken = (string) $response->json('token');
        $redirectUrl = $response->json('redirect_url');

        $donation->update([
            'midtrans_order_id' => $orderId,
            'midtrans_snap_token' => $snapToken,
            'midtrans_transaction_status' => 'pending',
            'midtrans_payment_type' => $channel['payment_type'],
            'payment_channel' => $channel['label'],
            'expires_at' => $donation->expires_at ?: now()->addMinutes(5),
        ]);

        return [
            'snap_token' => $snapToken,
            'order_id' => $orderId,
            'redirect_url' => is_string($redirectUrl) ? $redirectUrl : null,
            'payment_channel' => $channel['label'],
        ];
    }

    /**
     * Query Midtrans Transaction Status API and sync local donation status.
     *
     * @return array<string, mixed>
     */
    public function syncTransactionStatus(Donation $donation): array
    {
        $serverKey = (string) config('midtrans.server_key');
        if ($serverKey === '') {
            return [];
        }

        $orderId = $donation->midtrans_order_id ?: $donation->donation_code;
        $baseUrl = config('midtrans.is_production')
            ? "https://api.midtrans.com/v2/{$orderId}/status"
            : "https://api.sandbox.midtrans.com/v2/{$orderId}/status";

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->get($baseUrl);

        if (!$response->successful()) {
            Log::warning('Midtrans Status API check failed', [
                'order_id' => $orderId,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [];
        }

        $data = $response->json();
        if (!is_array($data)) {
            return [];
        }

        $transactionStatus = (string) ($data['transaction_status'] ?? 'pending');
        $this->handleTransactionStatus($donation, $transactionStatus, $data);

        return $data;
    }

    /**
     * Verify Midtrans webhook signature.
     *
     * @param array<string, mixed> $payload
     */
    public function verifySignature(array $payload): bool
    {
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');
        $serverKey = (string) config('midtrans.server_key');

        if ($serverKey === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        return hash_equals($expected, $signatureKey);
    }

    /**
     * Handle Midtrans transaction status update (settlement, capture, pending, expire/cancel/deny).
     *
     * @param array<string, mixed> $payload
     */
    public function handleTransactionStatus(Donation $donation, string $transactionStatus, array $payload = []): void
    {
        $normalized = strtolower($transactionStatus);

        if (in_array($normalized, ['settlement', 'capture'], true)) {
            $this->markAsPaid($donation, $normalized, $payload);

            return;
        }

        if (in_array($normalized, ['expire', 'cancel', 'deny', 'failure'], true)) {
            DB::transaction(function () use ($donation, $normalized, $payload): void {
                $wasVerified = $donation->status === 'verified';

                $donation->update([
                    'status' => 'rejected',
                    'midtrans_transaction_status' => $normalized,
                    'midtrans_transaction_id' => $payload['transaction_id'] ?? $donation->midtrans_transaction_id,
                    'midtrans_payment_type' => $payload['payment_type'] ?? $donation->midtrans_payment_type,
                    'rejection_reason' => $payload['reason'] ?? ('Pembayaran Midtrans berstatus: ' . strtoupper($normalized)),
                    'midtrans_payload' => $payload ?: $donation->midtrans_payload,
                ]);

                if ($wasVerified && $donation->campaign_id) {
                    $campaign = Campaign::find($donation->campaign_id);
                    if ($campaign) {
                        $campaign->decrement('collected_amount', min((float) $donation->amount, (float) $campaign->collected_amount));
                    }
                }
            });

            return;
        }

        $donation->update([
            'status' => 'pending',
            'midtrans_transaction_status' => $normalized ?: 'pending',
            'midtrans_transaction_id' => $payload['transaction_id'] ?? $donation->midtrans_transaction_id,
            'midtrans_payment_type' => $payload['payment_type'] ?? $donation->midtrans_payment_type,
            'va_number' => $payload['va_numbers'][0]['va_number'] ?? $donation->va_number,
            'midtrans_payload' => $payload ?: $donation->midtrans_payload,
        ]);
    }

    /**
     * Mark donation as paid/verified, update campaign total, log activity, and send receipt email.
     *
     * @param array<string, mixed> $payload
     */
    public function markAsPaid(Donation $donation, string $midtransStatus = 'settlement', array $payload = []): void
    {
        $becamePaid = false;

        DB::transaction(function () use ($donation, $midtransStatus, $payload, &$becamePaid): void {
            $locked = Donation::lockForUpdate()->findOrFail($donation->id);

            if ($locked->status === 'verified') {
                return;
            }

            $receiptNumber = $locked->receipt_number ?: $this->generateReceiptNumber();
            $channel = $this->resolvePaymentChannel($locked->payment_method);

            $locked->update([
                'status' => 'verified',
                'midtrans_order_id' => $locked->midtrans_order_id ?: $locked->donation_code,
                'midtrans_transaction_status' => $midtransStatus,
                'midtrans_transaction_id' => $payload['transaction_id'] ?? $locked->midtrans_transaction_id,
                'midtrans_payment_type' => $payload['payment_type'] ?? ($locked->midtrans_payment_type ?: $channel['payment_type']),
                'payment_channel' => $this->formatMidtransChannel($payload, $locked->payment_channel ?: $channel['label']),
                'va_number' => $payload['va_numbers'][0]['va_number'] ?? $locked->va_number,
                'receipt_number' => $receiptNumber,
                'paid_at' => $locked->paid_at ?: now(),
                'verified_at' => now(),
                'rejection_reason' => null,
                'midtrans_payload' => $payload ?: $locked->midtrans_payload,
            ]);

            if ($locked->campaign_id) {
                $campaign = Campaign::lockForUpdate()->find($locked->campaign_id);
                if ($campaign) {
                    $campaign->increment('collected_amount', $locked->amount);
                    $campaign->refresh();
                    if ($campaign->collected_amount >= $campaign->target_amount && $campaign->status === 'active') {
                        $campaign->update(['status' => 'completed']);
                    }
                }
            }

            AdminActivity::log(
                'Pembayaran Midtrans Berhasil',
                "Donasi {$locked->donation_code} (Resi {$receiptNumber}) lunas via Midtrans sebesar Rp " . number_format((float) $locked->amount, 0, ',', '.'),
                'Midtrans Payment'
            );

            $becamePaid = true;
        });

        $donation->refresh();

        if ($becamePaid || !$donation->receipt_sent_at) {
            $this->sendReceiptEmail($donation);
        }
    }

    public function sendReceiptEmail(Donation $donation): bool
    {
        if (empty($donation->donor_email)) {
            return false;
        }

        try {
            Mail::to($donation->donor_email)->send(new DonationReceiptMail($donation));
            $donation->update(['receipt_sent_at' => now()]);

            return true;
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email resi donasi', [
                'donation_code' => $donation->donation_code,
                'email' => $donation->donor_email,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Automatically expire a pending donation if its 5-minute payment window has elapsed.
     */
    public function expireIfOverdue(Donation $donation): bool
    {
        if ($donation->status !== 'pending' || !$donation->expires_at) {
            return false;
        }

        if (now()->lessThan($donation->expires_at)) {
            return false;
        }

        $this->handleTransactionStatus($donation, 'expire', [
            'order_id' => $donation->midtrans_order_id ?: $donation->donation_code,
            'transaction_status' => 'expire',
            'reason' => 'Batas waktu pembayaran 5 menit telah habis',
            'expired_at' => now()->toIso8601String(),
        ]);

        AdminActivity::log(
            'Pembayaran Midtrans Kedaluwarsa',
            "Transaksi {$donation->donation_code} otomatis gagal karena melewati batas waktu 5 menit.",
            'Midtrans Payment'
        );

        return true;
    }

    /**
     * Expire all overdue pending donations.
     */
    public function expireAllOverdue(): int
    {
        $overdue = Donation::where('status', 'pending')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->get();

        $count = 0;
        foreach ($overdue as $donation) {
            if ($this->expireIfOverdue($donation)) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * @return array{payment_type: string, label: string}
     */
    private function resolvePaymentChannel(?string $paymentMethod): array
    {
        $method = strtolower((string) $paymentMethod);

        if (str_contains($method, 'qris') || str_contains($method, 'gopay') || str_contains($method, 'e-wallet')) {
            return ['payment_type' => 'qris', 'label' => 'Midtrans QRIS / GoPay'];
        }

        if (str_contains($method, 'kartu') || str_contains($method, 'credit')) {
            return ['payment_type' => 'credit_card', 'label' => 'Midtrans Kartu Kredit / Debit'];
        }

        return ['payment_type' => 'bank_transfer', 'label' => 'Midtrans Virtual Account'];
    }

    /**
     * @return list<string>
     */
    private function resolveEnabledPayments(?string $paymentMethod): array
    {
        $method = strtolower((string) $paymentMethod);

        if (str_contains($method, 'qris') || str_contains($method, 'gopay') || str_contains($method, 'e-wallet')) {
            return ['gopay', 'shopeepay', 'other_qris'];
        }

        if (str_contains($method, 'kartu') || str_contains($method, 'credit')) {
            return ['credit_card'];
        }

        return ['bca_va', 'bni_va', 'bri_va', 'permata_va', 'echannel'];
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function formatMidtransChannel(array $payload, string $fallback): string
    {
        if (!empty($payload['va_numbers'][0]['bank'])) {
            return strtoupper((string) $payload['va_numbers'][0]['bank']) . ' Virtual Account (Midtrans)';
        }

        if (!empty($payload['payment_type'])) {
            return 'Midtrans ' . strtoupper(str_replace('_', ' ', (string) $payload['payment_type']));
        }

        return $fallback;
    }

    private function generateReceiptNumber(): string
    {
        return 'RCP-' . date('Ymd') . '-' . strtoupper(Str::random(6));
    }
}
