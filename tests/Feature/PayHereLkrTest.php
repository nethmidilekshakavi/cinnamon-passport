<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PayHereLkrTest extends TestCase
{
    use RefreshDatabase;

    public function test_sri_lankan_buyers_pay_in_rupees(): void
    {
        config([
            'services.payhere.merchant_id' => '1200000',
            'services.payhere.secret' => 'test_secret',
            'services.payhere.sandbox' => true,
            'services.payhere.lkr_rate' => 300,
        ]);

        $owner = User::factory()->create();
        $brand = Brand::create(['user_id' => $owner->id, 'name' => 'Ceylon Gold', 'district' => 'Galle']);
        $category = Category::firstOrCreate(['slug' => 'cinnamon-sticks'], ['name' => 'Cinnamon sticks']);
        $product = $brand->products()->create([
            'category_id' => $category->id, 'name' => 'Alba Sticks', 'quality_level' => 'high', 'grade' => 'Alba',
            'ingredients' => '100% Ceylon cinnamon', 'net_quantity' => 100, 'price' => 10, 'stock' => 5, 'is_published' => true,
        ]);

        $buyer = User::factory()->create();
        $this->actingAs($buyer)->post('/checkout/'.$product->slug, [
            'quantity' => 2, 'shipping_name' => 'Kamal Perera', 'shipping_address' => '5 Galle Road',
            'shipping_city' => 'Colombo', 'shipping_postal_code' => '00300', 'shipping_country' => 'Sri Lanka',
            'accept_prototype' => 1,
        ]);

        $order = Order::firstOrFail();
        $hash = strtoupper(md5('1200000'.$order->order_number.'6000.00'.'LKR'.strtoupper(md5('test_secret'))));

        $this->actingAs($buyer)->get(route('payhere.pay', $order))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('fields.currency', 'LKR')
                ->where('fields.amount', '6000.00')
                ->where('fields.hash', $hash));

        $sig = strtoupper(md5('1200000'.$order->order_number.'6000.00'.'LKR'.'2'.strtoupper(md5('test_secret'))));
        $this->post('/payhere/notify', [
            'merchant_id' => '1200000', 'order_id' => $order->order_number, 'payhere_amount' => '6000.00',
            'payhere_currency' => 'LKR', 'status_code' => '2', 'md5sig' => $sig,
        ])->assertOk();

        $this->assertSame('payhere:paid', $order->fresh()->payment_method);
    }
}