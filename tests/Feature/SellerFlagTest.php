<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SellerFlagTest extends TestCase
{
    use RefreshDatabase;

    public function test_pages_know_if_the_user_is_a_seller(): void
    {
        $seller = User::factory()->create(['role' => 'buyer', 'account_type' => 'seller']);
        $buyer = User::factory()->create(['role' => 'buyer', 'account_type' => 'buyer']);

        $this->actingAs($seller)->get('/about')->assertInertia(fn (Assert $p) => $p->where('isSeller', true));
        $this->actingAs($buyer)->get('/about')->assertInertia(fn (Assert $p) => $p->where('isSeller', false));
    }
}