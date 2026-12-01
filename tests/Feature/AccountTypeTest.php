<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AccountTypeTest extends TestCase
{
    use RefreshDatabase;

    private function details(): array
    {
        return [
            'name' => 'New Person',
            'email' => 'new@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ];
    }

    public function test_registering_from_the_sell_path_leads_to_the_brand_form(): void
    {
        $this->get('/start/seller');
        $this->post('/register', $this->details())->assertRedirect(route('seller.create'));

        $this->assertSame('seller', User::where('email', 'new@example.com')->first()->account_type);
    }

    public function test_a_normal_registration_is_a_buyer(): void
    {
        $this->post('/register', $this->details());

        $this->assertSame('buyer', User::where('email', 'new@example.com')->first()->account_type);
    }

    public function test_any_logged_in_buyer_can_open_the_sell_page_and_become_a_seller(): void
    {
        $buyer = User::factory()->create(['role' => 'buyer', 'account_type' => 'buyer']);

        $this->actingAs($buyer)->get('/sell')->assertOk();

        Brand::create(['user_id' => $buyer->id, 'name' => 'Upgrade Brand', 'district' => 'Galle']);
                $buyer = $buyer->fresh();

        $this->actingAs($buyer)->get('/about')->assertInertia(fn (Assert $p) => $p->where('isSeller', true));
        $this->actingAs($buyer)->get('/dashboard')->assertRedirect(route('seller.dashboard'));
    }

    public function test_prices_get_the_rupee_rate_from_the_server(): void
    {
        config(['services.payhere.lkr_rate' => 300]);

        $this->get('/about')->assertOk()->assertInertia(fn ($page) => $page->has('lkrRate'));
    }
}
