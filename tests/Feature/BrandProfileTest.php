<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BrandProfileTest extends TestCase
{
    use RefreshDatabase;

    private function seller(string $name = 'Profile Brand'): User
    {
        $user = User::factory()->create();
        Brand::create(['user_id' => $user->id, 'name' => $name, 'district' => 'Galle']);

        return $user;
    }

    private function details(array $override = []): array
    {
        return array_merge([
            'name' => 'Ceylon Gold Spice',
            'description' => 'Family growers from Galle.',
            'district' => 'Galle',
            'address' => '45 Temple Road',
            'contact_phone' => '+94 77 123 4567',
            'website' => 'https://example.com',
        ], $override);
    }

    public function test_a_new_brand_can_be_registered_with_a_logo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/sell/brand', $this->details(['logo' => UploadedFile::fake()->image('logo.png', 200, 200)]))
            ->assertRedirect(route('seller.dashboard'));

        $brand = $user->brand()->first();
        $this->assertSame('Ceylon Gold Spice', $brand->name);
        $this->assertSame('Galle', $brand->district);
        $this->assertNotNull($brand->slug);
        Storage::disk('public')->assertExists($brand->logo_path);
    }

    public function test_a_brand_can_be_registered_without_a_logo(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/sell/brand', $this->details())->assertRedirect(route('seller.dashboard'));

        $this->assertNull($user->brand()->first()->logo_path);
    }

    public function test_a_user_cannot_register_a_second_brand(): void
    {
        $user = $this->seller();

        $this->actingAs($user)->post('/sell/brand', $this->details())->assertRedirect(route('seller.dashboard'));

        $this->assertSame(1, Brand::where('user_id', $user->id)->count());
    }

    public function test_name_and_a_valid_district_are_required(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/sell/brand', $this->details(['name' => '', 'district' => 'Nowhere']))
            ->assertSessionHasErrors(['name', 'district']);
        $this->assertSame(0, Brand::count());
    }

    public function test_a_brand_name_must_be_unique(): void
    {
        $this->seller('Taken Name');

        $this->actingAs(User::factory()->create())->post('/sell/brand', $this->details(['name' => 'Taken Name']))
            ->assertSessionHasErrors('name');
    }

    public function test_a_bad_phone_number_or_website_is_refused(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/sell/brand', $this->details(['contact_phone' => 'abc', 'website' => 'not a url']))
            ->assertSessionHasErrors(['contact_phone', 'website']);
    }

    public function test_the_brand_profile_page_opens_for_a_seller_only(): void
    {
        $this->get('/seller/brand')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/seller/brand')->assertRedirect(route('seller.create'));
        $this->actingAs($this->seller())->get('/seller/brand')->assertOk();
    }

    public function test_a_seller_can_change_their_brand_details(): void
    {
        $user = $this->seller('Old Name');

        $this->actingAs($user)->put('/seller/brand', $this->details(['name' => 'New Name', 'district' => 'Kandy']))->assertRedirect();

        $brand = $user->brand()->first();
        $this->assertSame('New Name', $brand->name);
        $this->assertSame('Kandy', $brand->district);
        $this->assertSame('https://example.com', $brand->website);
    }

    public function test_keeping_the_same_name_is_allowed_but_taking_another_brands_name_is_not(): void
    {
        $user = $this->seller('Mine');
        $this->seller('Theirs');

        $this->actingAs($user)->put('/seller/brand', $this->details(['name' => 'Mine']))->assertSessionDoesntHaveErrors();
        $this->actingAs($user)->put('/seller/brand', $this->details(['name' => 'Theirs']))->assertSessionHasErrors('name');
    }

    public function test_the_logo_can_be_replaced_and_removed(): void
    {
        Storage::fake('public');
        $user = $this->seller();

        $this->actingAs($user)->put('/seller/brand', $this->details(['name' => 'Profile Brand', 'logo' => UploadedFile::fake()->image('one.png')]));
        $first = $user->brand()->first()->logo_path;
        Storage::disk('public')->assertExists($first);

        $this->actingAs($user)->put('/seller/brand', $this->details(['name' => 'Profile Brand', 'logo' => UploadedFile::fake()->image('two.png')]));
        $second = $user->brand()->first()->logo_path;
        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertExists($second);

        $this->actingAs($user)->put('/seller/brand', $this->details(['name' => 'Profile Brand', 'remove_logo' => 1]));
        $this->assertNull($user->brand()->first()->logo_path);
        Storage::disk('public')->assertMissing($second);
    }
}