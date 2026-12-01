<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class BrandFullProfileTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $extra = []): array
    {
        return array_merge([
            'name' => 'Full Profile Spice',
            'description' => 'Family grown cinnamon.',
            'category' => 'Cinnamon sticks and quills',
            'brand_type' => 'Producer / grower',
            'tagline' => 'Pure Ceylon, straight from the farm',
            'year_established' => 2005,
            'business_type' => 'Individual / sole proprietor',
            'business_reg_no' => 'PV 1234',
            'country' => 'Sri Lanka',
            'postal_code' => '12070',
            'district' => 'Kalutara',
            'address' => '31/3 Jayasinha Mawatha, Beruwala',
            'contact_phone' => '+94 77 272 8738',
            'business_email' => 'hello@fullprofile.lk',
            'whatsapp' => '+94 70 772 8738',
            'facebook_url' => 'https://facebook.com/fullprofile',
            'instagram_url' => 'https://instagram.com/fullprofile',
            'linkedin_url' => 'https://linkedin.com/company/fullprofile',
            'target_markets' => ['Europe', 'Middle East'],
            'shipping_methods' => ['Air freight', 'Courier (DHL, FedEx)'],
            'accepts_bulk' => 1,
            'moq' => 100,
            'certifications' => ['Organic', 'HACCP'],
            'quality_description' => 'Hand peeled and sun dried.',
        ], $extra);
    }

    private function buyer(): User
    {
        return User::factory()->create(['role' => 'buyer']);
    }

    public function test_seller_can_register_a_brand_with_all_new_fields(): void
    {
        Storage::fake('public');
        $user = $this->buyer();

        $this->actingAs($user)->post(route('seller.brand.store'), $this->payload([
            'logo' => UploadedFile::fake()->image('logo.png'),
            'cover' => UploadedFile::fake()->image('cover.jpg', 1200, 400),
            'gallery' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
            'certificate_files' => [UploadedFile::fake()->create('organic.pdf', 100, 'application/pdf')],
        ]))->assertRedirect(route('seller.dashboard'));

        $brand = $user->fresh()->brand;
        $this->assertNotNull($brand);
        $this->assertSame('Producer / grower', $brand->brand_type);
        $this->assertSame(2005, (int) $brand->year_established);
        $this->assertSame(['Europe', 'Middle East'], $brand->target_markets);
        $this->assertTrue((bool) $brand->accepts_bulk);
        $this->assertSame(100, (int) $brand->moq);
        $this->assertCount(2, $brand->gallery);
        $this->assertCount(1, $brand->certificate_files);
        Storage::disk('public')->assertExists($brand->cover_path);
        Storage::disk('public')->assertExists($brand->gallery[0]);
    }

    public function test_moq_is_dropped_when_bulk_orders_are_off(): void
    {
        $user = $this->buyer();

        $this->actingAs($user)->post(route('seller.brand.store'), $this->payload(['accepts_bulk' => 0, 'moq' => 50]))
            ->assertRedirect(route('seller.dashboard'));

        $brand = $user->fresh()->brand;
        $this->assertFalse((bool) $brand->accepts_bulk);
        $this->assertNull($brand->moq);
    }

    public function test_invalid_values_are_rejected(): void
    {
        $this->actingAs($this->buyer())->post(route('seller.brand.store'), $this->payload([
            'business_email' => 'not-an-email',
            'facebook_url' => 'nope',
            'year_established' => 1500,
            'target_markets' => ['Mars'],
        ]))->assertSessionHasErrors(['business_email', 'facebook_url', 'year_established', 'target_markets.0']);
    }

    public function test_profile_page_gets_brand_and_options_and_update_can_remove_gallery_images(): void
    {
        Storage::fake('public');
        $user = $this->buyer();

        $this->actingAs($user)->post(route('seller.brand.store'), $this->payload([
            'gallery' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
        ]));

        $user = $user->fresh();
        $first = $user->brand->gallery[0];

        $this->actingAs($user)->get(route('seller.brand.edit'))->assertInertia(fn (Assert $p) => $p
            ->component('Seller/EditBrand')
            ->where('brand.tagline', 'Pure Ceylon, straight from the farm')
            ->has('options.categories')
            ->has('options.certifications'));

        $this->actingAs($user)->put(route('seller.brand.update'), $this->payload([
            'tagline' => 'New tagline',
            'remove_gallery' => [$first],
        ]))->assertSessionHasNoErrors();

        $brand = $user->fresh()->brand;
        $this->assertSame('New tagline', $brand->tagline);
        $this->assertCount(1, $brand->gallery);
        $this->assertNotContains($first, $brand->gallery);
        Storage::disk('public')->assertMissing($first);
    }

    public function test_create_page_shares_the_option_lists(): void
    {
        $this->actingAs($this->buyer())->get('/sell')->assertInertia(fn (Assert $p) => $p
            ->component('Seller/CreateBrand')
            ->has('options.targetMarkets')
            ->has('options.shippingMethods'));
    }
}