<?php

namespace App\Mail;

use App\Models\Donation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DonationReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Donation $donation)
    {
    }

    public function envelope(): Envelope
    {
        $receiptNo = $this->donation->receipt_number ?? $this->donation->donation_code;

        return new Envelope(
            subject: "Bukti Pembayaran Donasi {$receiptNo} - DonasiCare",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.donation-receipt',
            with: [
                'donation' => $this->donation->loadMissing('campaign'),
            ],
        );
    }
}
