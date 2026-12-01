<?php

namespace App\Listeners;

use App\Models\User;
use Illuminate\Auth\Events\Registered;

class SetAccountType
{
    /** The choice made on the welcome page (buyer or seller) becomes the account type. */
    public function handle(Registered $event): void
    {
        $user = $event->user;

        if (! $user instanceof User) {
            return;
        }

        $type = session('intent') === 'seller' ? 'seller' : 'buyer';

        $user->forceFill(['account_type' => $type])->save();
        session()->forget('login_as');
    }
}