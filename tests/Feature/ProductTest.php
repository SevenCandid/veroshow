<?php

namespace Tests\Feature;

use App\Models\BusinessProfile;
use App\Models\Catalogue;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    private function catalogue(User $user): Catalogue
    {
        $profile = $user->businessProfiles()->create(['business_name' => 'Test Business']);
        return $user->catalogues()->create(['business_profile_id' => $profile->id, 'name' => 'Menu', 'slug' => 'menu-'.Str::random(6)]);
    }

    public function test_user_can_create_product_with_stable_slug(): void
    {
        $user = User::factory()->create();
        $catalogue = $this->catalogue($user);

        $response = $this->actingAs($user)->post(route('products.store'), [
            'catalogue_id' => $catalogue->id,
            'name' => 'Classic Shirt',
            'price' => 125.00,
            'currency' => 'GHS',
            'availability_status' => 'available',
            'visibility_status' => 'visible',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('products', ['catalogue_id' => $catalogue->id, 'slug' => 'classic-shirt', 'price_minor' => 12500]);
    }

    public function test_user_cannot_manage_another_users_product(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $catalogue = $this->catalogue($owner);
        $product = $catalogue->products()->create(['user_id' => $owner->id, 'name' => 'Secret', 'slug' => 'secret', 'price_minor' => 100, 'currency' => 'GHS']);

        $this->actingAs($other)->get(route('products.edit', $product))->assertForbidden();
    }

    public function test_catalogue_product_limit_is_enforced(): void
    {
        $user = User::factory()->create();
        $catalogue = $this->catalogue($user);
        foreach (range(1, 10) as $i) $catalogue->products()->create(['user_id' => $user->id, 'name' => 'Product '.$i, 'slug' => 'product-'.$i, 'price_minor' => 100, 'currency' => 'GHS']);

        $this->actingAs($user)->post(route('products.store'), [
            'catalogue_id' => $catalogue->id, 'name' => 'Eleventh', 'price' => 1.00,
            'currency' => 'GHS', 'availability_status' => 'available', 'visibility_status' => 'visible',
        ])->assertSessionHasErrors('name');
        $this->assertDatabaseMissing('products', ['name' => 'Eleventh']);
    }
}
