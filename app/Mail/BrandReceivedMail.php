<?php

namespace App\Mail;

use App\Models\Brand;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BrandReceivedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Brand $brand)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'We received your brand application');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.brand-received', with: ['brand' => $this->brand]);
    }
}