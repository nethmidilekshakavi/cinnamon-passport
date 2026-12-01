<?php

namespace App\Mail;

use App\Models\Brand;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BrandApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Brand $brand)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Your brand is approved - welcome to Cinnamon Trust');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.brand-approved', with: [
            'brand' => $this->brand,
            'cardUrl' => route('seller.card'),
            'dashboardUrl' => route('seller.dashboard'),
        ]);
    }
}