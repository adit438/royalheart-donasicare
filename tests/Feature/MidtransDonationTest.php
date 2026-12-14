<?php

namespace Tests\Feature;

use App\Mail\DonationReceiptMail;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MidtransDonationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'midtrans.is_production' => false,
            'midtrans.server_key' => 'SB-Mid-server-TESTKEY123',
            'midtrans.client_key' => 'SB-Mid-client-TESTKEY123',
        ]);
    }

    public function test_donor_can_donate_via_midtrans_sandbox_and_receive_email_and_web_receipt(): void
    {
        Mail::fake();

        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'sandbox-snap-token-123',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/sandbox-snap-token-123',
            ], 201),
            'https://api.sandbox.midtrans.com/v2/*/status' => Http::response([
                'transaction_status' => 'settlement',
                'transaction_id' => 'mid-trx-sandbox-999',
                'payment_type' => 'bank_transfer',
                'va_numbers' => [
                    ['bank' => 'bca', 'va_number' => '12345678901'],
                ],
            ], 200),
        ]);

        $user = User::factory()->create([
            'role' => 'donatur',
        ]);

        $category = Category::create([
            'name' => 'Kemanusiaan',
            'slug' => 'kemanusiaan',
            'status' => 'active',
        ]);

        $campaign = Campaign::create([
            'category_id' => $category->id,
            'title' => 'Bantuan Pangan Darurat',
            'slug' => 'bantuan-pangan-darurat',
            'description' => 'Kampanye bantuan pangan.',
            'target_amount' => 1000000,
            'collected_amount' => 0,
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->post(route('donate.store'), [
            'campaign_id' => $campaign->id,
            'donor_name' => 'Budi Santoso',
            'donor_email' => 'budi@example.com',
            'donor_phone' => '081234567890',
            'amount' => 100000,
            'payment_method' => 'Transfer Bank / Virtual Account',
            'message' => 'Semoga bermanfaat',
        ]);

        $donation = Donation::first();
        $this->assertNotNull($donation);
        $this->assertSame('sandbox-snap-token-123', $donation->midtrans_snap_token);
        $this->assertNotNull($donation->expires_at);
        $this->assertSame('pending', $donation->status);

        $response->assertRedirect('https://app.sandbox.midtrans.com/snap/v2/vtweb/sandbox-snap-token-123');

        $receiptResponse = $this->actingAs($user)->get(route('donate.receipt', $donation->donation_code));
        $receiptResponse->assertOk();
        $receiptResponse->assertSee('BUKTI PEMBAYARAN DONASI');

        $donation->refresh();
        $campaign->refresh();

        $this->assertSame('verified', $donation->status);
        $this->assertSame('settlement', $donation->midtrans_transaction_status);
        $this->assertSame('mid-trx-sandbox-999', $donation->midtrans_transaction_id);
        $this->assertSame('12345678901', $donation->va_number);
        $this->assertNotNull($donation->receipt_number);
        $this->assertNotNull($donation->paid_at);
        $this->assertNotNull($donation->receipt_sent_at);
        $this->assertEquals(100000, (float) $campaign->collected_amount);

        Mail::assertSent(DonationReceiptMail::class, function (DonationReceiptMail $mail) use ($donation): bool {
            return $mail->hasTo('budi@example.com')
                && $mail->donation->id === $donation->id;
        });

        $receiptResponse->assertSee($donation->receipt_number);
        $receiptResponse->assertSee('Budi Santoso');
        $receiptResponse->assertSee('Bantuan Pangan Darurat');
    }

    public function test_admin_can_sync_midtrans_sandbox_status_and_resend_receipt(): void
    {
        Mail::fake();

        Http::fake([
            'https://api.sandbox.midtrans.com/v2/DNC-TEST-001/status' => Http::response([
                'transaction_status' => 'settlement',
                'transaction_id' => 'mid-admin-sync-001',
                'payment_type' => 'qris',
            ], 200),
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $donation = Donation::create([
            'donation_code' => 'DNC-TEST-001',
            'midtrans_order_id' => 'DNC-TEST-001',
            'donor_name' => 'Siti Aminah',
            'donor_email' => 'siti@example.com',
            'amount' => 50000,
            'payment_method' => 'QRIS / E-Wallet',
            'payment_channel' => 'Midtrans QRIS / GoPay',
            'status' => 'pending',
            'midtrans_transaction_status' => 'pending',
            'expires_at' => now()->addMinutes(5),
        ]);

        $indexResponse = $this->actingAs($admin)->get(route('admin.payments.verification'));
        $indexResponse->assertOk();
        $indexResponse->assertSee('Monitoring Pembayaran Otomatis Midtrans');
        $indexResponse->assertSee('DNC-TEST-001');

        $verifyResponse = $this->actingAs($admin)->post(route('admin.payments.verify', $donation->id), [
            'action' => 'verify',
        ]);
        $verifyResponse->assertRedirect();

        $donation->refresh();
        $this->assertSame('verified', $donation->status);
        $this->assertSame('mid-admin-sync-001', $donation->midtrans_transaction_id);
        $this->assertNotNull($donation->receipt_number);

        Mail::assertSent(DonationReceiptMail::class, 1);

        $resendResponse = $this->actingAs($admin)->post(route('admin.payments.resend-receipt', $donation->id));
        $resendResponse->assertRedirect();

        Mail::assertSent(DonationReceiptMail::class, 2);
    }

    public function test_pending_donation_automatically_expires_after_five_minutes(): void
    {
        $user = User::factory()->create([
            'role' => 'donatur',
        ]);

        $donation = Donation::create([
            'donation_code' => 'DNC-EXPIRE-001',
            'midtrans_order_id' => 'DNC-EXPIRE-001',
            'donor_name' => 'Andi Wijaya',
            'donor_email' => 'andi@example.com',
            'amount' => 75000,
            'payment_method' => 'Transfer Bank / Virtual Account',
            'payment_channel' => 'Midtrans Virtual Account',
            'status' => 'pending',
            'midtrans_transaction_status' => 'pending',
            'expires_at' => now()->subSeconds(5),
        ]);

        $statusResponse = $this->actingAs($user)->getJson(route('donate.status', $donation->donation_code));
        $statusResponse->assertOk();
        $statusResponse->assertJson([
            'status' => 'rejected',
            'midtrans_transaction_status' => 'expire',
        ]);

        $donation->refresh();
        $this->assertSame('rejected', $donation->status);
        $this->assertSame('expire', $donation->midtrans_transaction_status);

        $payAttempt = $this->actingAs($user)->post(route('donate.midtrans.sync', $donation->donation_code));
        $payAttempt->assertRedirect(route('donate.checkout', $donation->donation_code));

        $donation->refresh();
        $this->assertSame('rejected', $donation->status);
    }
}
