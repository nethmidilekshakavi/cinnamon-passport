<?php

namespace Tests\Feature;

use App\Mail\WelcomeMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RegisterEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_buyer_registration_sends_welcome_email(): void
    {
        Mail::fake();

        $this->post('/register', [
            'name' => 'Buyer One',
            'email' => 'buyer1@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        Mail::assertSent(WelcomeMail::class, fn ($m) => $m->hasTo('buyer1@example.com') && $m->intent === 'buyer');
    }

    public function test_seller_intent_sends_seller_email(): void
    {
        Mail::fake();

        $this->withSession(['intent' => 'seller'])->post('/register', [
            'name' => 'Seller One',
            'email' => 'seller1@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        Mail::assertSent(WelcomeMail::class, fn ($m) => $m->hasTo('seller1@example.com') && $m->intent === 'seller');
    }

    public function test_login_and_register_pages_load(): void
    {
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }
}