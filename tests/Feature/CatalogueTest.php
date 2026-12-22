<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class CatalogueTest extends TestCase
{
    use RefreshDatabase;
    public function test_user_can_create_catalogue_with_unique_slug(): void
    {
        $user=User::factory()->create(); $profile=$user->businessProfiles()->create(['business_name'=>'Test Business']);
        $this->actingAs($user)->post(route('catalogues.store'), ['name'=>'Summer Menu','description'=>'Seasonal','business_profile_id'=>$profile->id])->assertRedirect();
        $this->assertDatabaseHas('catalogues',['user_id'=>$user->id,'slug'=>'summer-menu','publication_status'=>'draft']);
    }
    public function test_catalogue_can_be_published_and_unpublished(): void
    {
        $user=User::factory()->create(); $profile=$user->businessProfiles()->create(['business_name'=>'Test Business']); $catalogue=$user->catalogues()->create(['business_profile_id'=>$profile->id,'name'=>'Menu','slug'=>'menu']);
        $this->actingAs($user)->patch(route('catalogues.publish',$catalogue))->assertRedirect(); $this->assertDatabaseHas('catalogues',['id'=>$catalogue->id,'publication_status'=>'published']);
        $this->actingAs($user)->patch(route('catalogues.unpublish',$catalogue))->assertRedirect(); $this->assertDatabaseHas('catalogues',['id'=>$catalogue->id,'publication_status'=>'draft']);
    }
    public function test_user_cannot_access_another_users_catalogue(): void
    {
        $owner=User::factory()->create(); $profile=$owner->businessProfiles()->create(['business_name'=>'Owner']); $catalogue=$owner->catalogues()->create(['business_profile_id'=>$profile->id,'name'=>'Private','slug'=>'private']);
        $this->actingAs(User::factory()->create())->get(route('catalogues.edit',$catalogue))->assertForbidden();
    }
    public function test_catalogue_limit_is_enforced(): void
    {
        $user=User::factory()->create(); $profile=$user->businessProfiles()->create(['business_name'=>'Business']); $user->catalogues()->create(['business_profile_id'=>$profile->id,'name'=>'One','slug'=>'one']);
        $this->actingAs($user)->post(route('catalogues.store'),['name'=>'Two','business_profile_id'=>$profile->id])->assertSessionHasErrors('name');
    }
}
