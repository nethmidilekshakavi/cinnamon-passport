<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    protected $signature = 'app:make-admin {email} {password} {name=Admin}';

    protected $description = 'Create (or update) the owner/admin account';

    public function handle(): int
    {
        $user = User::firstOrNew(['email' => $this->argument('email')]);
        $user->name = $this->argument('name');
        $user->password = $this->argument('password');
        $user->role = $user->role ?: 'buyer';
        $user->email_verified_at = $user->email_verified_at ?: now();
        $user->is_admin = true;
        $user->save();

        $this->info('Admin ready: '.$user->email);

        return self::SUCCESS;
    }
}