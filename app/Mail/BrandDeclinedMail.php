<?php

namespace App\Mail;

use App\Models\Brand;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BrandDeclinedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Brand $brand)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'About your Cinnamon Trust brand application');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.brand-declined', with: [
            'brand' => $this->brand,
            'editUrl' => route('seller.brand.edit'),
        ]);
    }
}