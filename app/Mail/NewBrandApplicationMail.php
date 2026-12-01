<?php

namespace App\Mail;

use App\Models\Brand;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewBrandApplicationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Brand $brand)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'New seller application: '.$this->brand->name);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.new-brand-application', with: [
            'brand' => $this->brand,
            'owner' => $this->brand->user,
            'reviewUrl' => route('admin.brands.show', $this->brand->id),
        ]);
    }
}