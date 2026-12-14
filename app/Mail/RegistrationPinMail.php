<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RegistrationPinMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $name,
        public string $pin,
        public int $expiresMinutes = 10,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Kode PIN Verifikasi Akun ({$this->pin}) - DonasiCare",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.registration-pin',
        );
    }
}
