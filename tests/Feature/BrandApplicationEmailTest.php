<?php

namespace Tests\Feature;

use App\Mail\BrandReceivedMail;
use App\Mail\NewBrandApplicationMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BrandApplicationEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_shop_and_seller_both_get_an_email_when_a_brand_applies(): void
    {
        Mail::fake();
        config(['mail.from.address' => 'shop@example.com']);

        $user = User::factory()->create(['role' => 'buyer']);
        $this->actingAs($user)->post(route('seller.brand.store'), ['name' => 'Mail Spice', 'district' => 'Galle']);

        Mail::assertSent(NewBrandApplicationMail::class, fn ($m) => $m->hasTo('shop@example.com'));
        Mail::assertSent(BrandReceivedMail::class, fn ($m) => $m->hasTo($user->email));
    }
}