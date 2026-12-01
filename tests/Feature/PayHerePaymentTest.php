<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PayHerePaymentTest extends TestCase
{
    use RefreshDatabase;

    private function setup_payhere(): void
    {
        config([
            'services.payhere.merchant_id' => '1200000',
            'services.payhere.secret' => 'test_secret',
            'services.payhere.sandbox' => true,
            'services.payhere.trust_return' => false,
        ]);
    }

    private function product(): Product
    {
        $owner = User::factory()->create();
        $brand = Brand::create(['user_id' => $owner->id, 'name' => 'Ceylon Gold', 'district' => 'Galle']);
        $category = Category::firstOrCreate(['slug' => 'cinnamon-sticks'], ['name' => 'Cinnamon sticks']);

        return $brand->products()->create([
            'category_id' => $category->id,
            'name' => 'Alba Sticks',
            'quality_level' => 'high',
            'grade' => 'Alba',
            'ingredients' => '100% Ceylon cinnamon',
            'net_quantity' => 100,
            'price' => 10,
            'stock' => 5,
            'is_published' => true,
        ]);
    }

    private function details(): array
    {
        return [
            'quantity' => 2,
            'shipping_name' => 'Emma Buyer',
            'shipping_address' => '12 High Street',
            'shipping_city' => 'London',
            'shipping_postal_code' => 'N1 1AA',
            'shipping_country' => 'United Kingdom',
            'accept_prototype' => 1,
        ];
    }

    private function sig(string $orderNumber, string $amount, string $status): string
    {
        return strtoupper(md5('1200000'.$orderNumber.$amount.'USD'.$status.strtoupper(md5('test_secret'))));
    }

    public function test_checkout_reserves_stock_and_sends_buyer_to_payhere(): void
    {
        $this->setup_payhere();
        $product = $this->product();
        $buyer = User::factory()->create();

        $response = $this->actingAs($buyer)->post('/checkout/'.$product->slug, $this->details());

        $order = Order::firstOrFail();
        $response->assertRedirect(route('payhere.pay', $order));
        $this->assertSame('payhere:pending', $order->payment_method);
        $this->assertSame(3, $product->fresh()->stock);

        $expectedHash = strtoupper(md5('1200000'.$order->order_number.'20.00'.'USD'.strtoupper(md5('test_secret'))));

        $this->actingAs($buyer)->get(route('payhere.pay', $order))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Checkout/PayHere')
                ->where('action', 'https://sandbox.payhere.lk/pay/checkout')
                ->where('fields.hash', $expectedHash)
                ->where('fields.amount', '20.00'));
    }

    public function test_valid_notify_marks_order_paid_and_bad_signature_is_rejected(): void
    {
        $this->setup_payhere();
        $product = $this->product();
        $buyer = User::factory()->create();
        $this->actingAs($buyer)->post('/checkout/'.$product->slug, $this->details());
        $order = Order::firstOrFail();

        $this->post('/payhere/notify', [
            'merchant_id' => '1200000', 'order_id' => $order->order_number, 'payhere_amount' => '20.00',
            'payhere_currency' => 'USD', 'status_code' => '2', 'md5sig' => 'WRONG',
        ])->assertStatus(400);
        $this->assertSame('payhere:pending', $order->fresh()->payment_method);

        $this->post('/payhere/notify', [
            'merchant_id' => '1200000', 'order_id' => $order->order_number, 'payhere_amount' => '20.00',
            'payhere_currency' => 'USD', 'status_code' => '2', 'md5sig' => $this->sig($order->order_number, '20.00', '2'),
        ])->assertOk();
        $this->assertSame('payhere:paid', $order->fresh()->payment_method);
    }

    public function test_cancelling_the_payment_cancels_order_and_restores_stock(): void
    {
        $this->setup_payhere();
        $product = $this->product();
        $buyer = User::factory()->create();
        $this->actingAs($buyer)->post('/checkout/'.$product->slug, $this->details());
        $order = Order::firstOrFail();

        $this->actingAs($buyer)->get(route('payhere.cancel', $order))->assertRedirect(route('market.index'));

        $this->assertSame(Order::CANCELLED, $order->fresh()->status);
        $this->assertSame(5, $product->fresh()->stock);
    }

    public function test_without_merchant_id_simulated_payment_still_works(): void
    {
        config(['services.payhere.merchant_id' => null, 'services.stripe.secret' => null]);
        $product = $this->product();
        $buyer = User::factory()->create();

        $this->actingAs($buyer)->post('/checkout/'.$product->slug, $this->details())->assertRedirect();

        $this->assertSame('simulated', Order::firstOrFail()->payment_method);
    }
}