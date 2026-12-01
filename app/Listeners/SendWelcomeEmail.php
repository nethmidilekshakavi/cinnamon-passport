<?php

namespace App\Listeners;

use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Mail;

class SendWelcomeEmail
{
    public function handle(Registered $event): void
    {
        $user = $event->user;

        if (! $user instanceof User || empty($user->email)) {
            return;
        }

        $intent = session('intent') === 'seller' ? 'seller' : 'buyer';

        try {
            Mail::to($user->email)->send(new WelcomeMail($user, $intent));
        } catch (\Throwable $e) {
            // never block registration because of a mail problem
            report($e);
        }
    }
}