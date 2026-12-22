<?php

namespace Tests\Feature;

use App\Models\BusinessProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_business_profile_form(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('business-profile.edit'))
            ->assertOk()
            ->assertSee('Business profile');

        $this->assertDatabaseHas('business_profiles', [
            'user_id' => $user->id,
        ]);
    }

    public function test_authenticated_user_can_update_owned_business_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch(route('business-profile.update'), [
                'business_name' => 'VeroSeven Boutique',
                'business_description' => 'A Ghanaian fashion business.',
                'whatsapp_number' => '+233241234567',
                'city' => 'Accra',
                'region' => 'Greater Accra',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('business_profiles', [
            'user_id' => $user->id,
            'business_name' => 'VeroSeven Boutique',
            'city' => 'Accra',
        ]);
    }

    public function test_guest_cannot_access_business_profile(): void
    {
        $this->get(route('business-profile.edit'))
            ->assertRedirect(route('login'));
    }
}
