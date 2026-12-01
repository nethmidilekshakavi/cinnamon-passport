<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public User $user, public string $intent = 'buyer')
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->intent === 'seller'
                ? 'Welcome to Cinnamon Trust - set up your brand'
                : 'Welcome to Cinnamon Trust',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.welcome');
    }
}