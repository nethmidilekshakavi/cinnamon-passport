<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SellerLandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_seller_without_a_brand_is_sent_to_create_one(): void
    {
        $seller = User::factory()->create(['role' => 'buyer', 'account_type' => 'seller']);

        $this->actingAs($seller)->get('/dashboard')->assertRedirect(route('seller.dashboard'));
        $this->actingAs($seller)->get('/seller/dashboard')->assertRedirect(route('seller.create'));
    }

    public function test_a_buyer_still_goes_to_the_marketplace(): void
    {
        $buyer = User::factory()->create(['role' => 'buyer', 'account_type' => 'buyer']);

        $this->actingAs($buyer)->get('/dashboard')->assertRedirect(route('market.index'));
    }
}