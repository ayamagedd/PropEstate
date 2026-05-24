<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role'     => 'admin',
            'is_admin' => true,
            'is_active' => true,
        ]);
    }

    public function test_admin_dashboard_loads(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertStatus(200);
    }

    public function test_admin_can_view_users(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get('/admin/users');
        $response->assertStatus(200);
    }

    public function test_admin_can_approve_property(): void
    {
        $admin = $this->createAdmin();
        $agent = User::factory()->create(['role' => 'agent', 'is_admin' => false, 'is_active' => true]);
        $property = Property::factory()->create([
            'user_id' => $agent->id,
            'status'  => 'pending',
        ]);

        $response = $this->actingAs($admin)->post("/admin/properties/approve/{$property->id}");
        $response->assertRedirect();

        $this->assertDatabaseHas('properties', [
            'id'     => $property->id,
            'status' => 'approved',
        ]);
    }

    public function test_admin_can_reject_property_with_notes(): void
    {
        $admin = $this->createAdmin();
        $agent = User::factory()->create(['role' => 'agent', 'is_admin' => false, 'is_active' => true]);
        $property = Property::factory()->create([
            'user_id' => $agent->id,
            'status'  => 'pending',
        ]);

        $response = $this->actingAs($admin)->post("/admin/properties/reject/{$property->id}", [
            'rejection_notes' => 'Property description is insufficient. Please add more details.',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('properties', [
            'id'     => $property->id,
            'status' => 'rejected',
        ]);
    }

    public function test_admin_cannot_deactivate_self(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->post("/admin/users/{$admin->id}/toggle-active");
        $response->assertRedirect();
        $response->assertSessionHas('error');

        $admin->refresh();
        $this->assertTrue($admin->is_active);
    }

    public function test_admin_can_view_pending_properties(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get('/admin/properties/pending');
        $response->assertStatus(200);
    }

    public function test_non_admin_cannot_access_admin_routes(): void
    {
        $agent = User::factory()->create(['role' => 'agent', 'is_admin' => false, 'is_active' => true]);

        $response = $this->actingAs($agent)->get('/admin');
        $response->assertStatus(403);
    }
}
