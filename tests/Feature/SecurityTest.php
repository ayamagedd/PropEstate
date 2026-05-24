<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that non-approved properties are not visible to public.
     */
    public function test_pending_property_returns_404_for_public(): void
    {
        $agent = User::factory()->create(['role' => 'agent', 'is_admin' => false, 'is_active' => true]);
        $property = Property::factory()->create([
            'user_id' => $agent->id,
            'status'  => 'pending',
        ]);

        $response = $this->get("/properties/{$property->slug}");
        $response->assertStatus(404);
    }

    /**
     * Test that rejected properties are not visible to public.
     */
    public function test_rejected_property_returns_404_for_public(): void
    {
        $agent = User::factory()->create(['role' => 'agent', 'is_admin' => false, 'is_active' => true]);
        $property = Property::factory()->create([
            'user_id' => $agent->id,
            'status'  => 'rejected',
        ]);

        $response = $this->get("/properties/{$property->slug}");
        $response->assertStatus(404);
    }

    /**
     * Test that owner can see their own pending property.
     */
    public function test_owner_can_view_own_pending_property(): void
    {
        $agent = User::factory()->create(['role' => 'agent', 'is_admin' => false, 'is_active' => true]);
        $property = Property::factory()->create([
            'user_id' => $agent->id,
            'status'  => 'pending',
        ]);

        $response = $this->actingAs($agent)->get("/properties/{$property->slug}");
        $response->assertStatus(200);
    }

    /**
     * Test that admin can see any pending property.
     */
    public function test_admin_can_view_any_pending_property(): void
    {
        $agent = User::factory()->create(['role' => 'agent', 'is_admin' => false, 'is_active' => true]);
        $admin = User::factory()->create(['role' => 'admin', 'is_admin' => true, 'is_active' => true]);
        $property = Property::factory()->create([
            'user_id' => $agent->id,
            'status'  => 'pending',
        ]);

        $response = $this->actingAs($admin)->get("/properties/{$property->slug}");
        $response->assertStatus(200);
    }

    /**
     * Test that another buyer cannot view someone's pending property.
     */
    public function test_other_user_cannot_view_pending_property(): void
    {
        $agent = User::factory()->create(['role' => 'agent', 'is_admin' => false, 'is_active' => true]);
        $buyer = User::factory()->create(['role' => 'buyer', 'is_admin' => false, 'is_active' => true]);
        $property = Property::factory()->create([
            'user_id' => $agent->id,
            'status'  => 'pending',
        ]);

        $response = $this->actingAs($buyer)->get("/properties/{$property->slug}");
        $response->assertStatus(404);
    }

    /**
     * Test that a buyer cannot edit another agent's property.
     */
    public function test_buyer_cannot_edit_property(): void
    {
        $agent = User::factory()->create(['role' => 'agent', 'is_admin' => false, 'is_active' => true]);
        $buyer = User::factory()->create(['role' => 'buyer', 'is_admin' => false, 'is_active' => true]);
        $property = Property::factory()->create([
            'user_id' => $agent->id,
            'status'  => 'approved',
        ]);

        $response = $this->actingAs($buyer)->get("/properties/{$property->slug}/edit");
        $response->assertStatus(403);
    }

    /**
     * Test that is_admin cannot be set via registration mass assignment.
     */
    public function test_mass_assignment_protection_on_register(): void
    {
        $response = $this->post('/register', [
            'name'                  => 'Hacker',
            'email'                 => 'hacker@example.com',
            'password'              => 'StrongPass1!',
            'password_confirmation' => 'StrongPass1!',
            'is_admin'              => true,
            'role'                  => 'admin',
        ]);

        $user = User::where('email', 'hacker@example.com')->first();
        $this->assertNotNull($user);
        $this->assertFalse($user->is_admin);
        $this->assertNotEquals('admin', $user->role);
    }

    /**
     * Test approved properties are visible to public.
     */
    public function test_approved_property_visible_to_public(): void
    {
        $agent = User::factory()->create(['role' => 'agent', 'is_admin' => false, 'is_active' => true]);
        $property = Property::factory()->create([
            'user_id' => $agent->id,
            'status'  => 'approved',
        ]);

        $response = $this->get("/properties/{$property->slug}");
        $response->assertStatus(200);
    }
}
