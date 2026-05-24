<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Property;
use App\Models\Amenity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function createBuyer(): User
    {
        return User::factory()->create([
            'role'     => 'buyer',
            'is_admin' => false,
            'is_active' => true,
        ]);
    }

    private function createAgent(): User
    {
        return User::factory()->create([
            'role'     => 'agent',
            'is_admin' => false,
            'is_active' => true,
        ]);
    }

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role'     => 'admin',
            'is_admin' => true,
            'is_active' => true,
        ]);
    }

    // ── Buyer Restrictions ────────────────────────────────────
    public function test_buyer_cannot_access_property_create(): void
    {
        $buyer = $this->createBuyer();

        $response = $this->actingAs($buyer)->get('/properties-create');
        $response->assertStatus(403);
    }

    public function test_buyer_cannot_access_agent_dashboard_leads(): void
    {
        $buyer = $this->createBuyer();

        $response = $this->actingAs($buyer)->get('/dashboard/leads');
        $response->assertStatus(403);
    }

    public function test_buyer_cannot_access_agent_tasks(): void
    {
        $buyer = $this->createBuyer();

        $response = $this->actingAs($buyer)->get('/dashboard/tasks');
        $response->assertStatus(403);
    }

    public function test_buyer_cannot_access_performance(): void
    {
        $buyer = $this->createBuyer();

        $response = $this->actingAs($buyer)->get('/dashboard/performance');
        $response->assertStatus(403);
    }

    public function test_buyer_cannot_access_admin_panel(): void
    {
        $buyer = $this->createBuyer();

        $response = $this->actingAs($buyer)->get('/admin');
        $response->assertStatus(403);
    }

    // ── Agent Permissions ─────────────────────────────────────
    public function test_agent_can_access_property_create(): void
    {
        $agent = $this->createAgent();

        $response = $this->actingAs($agent)->get('/properties-create');
        $response->assertStatus(200);
    }

    public function test_agent_can_access_leads(): void
    {
        $agent = $this->createAgent();

        $response = $this->actingAs($agent)->get('/dashboard/leads');
        $response->assertStatus(200);
    }

    public function test_agent_cannot_access_admin_panel(): void
    {
        $agent = $this->createAgent();

        $response = $this->actingAs($agent)->get('/admin');
        $response->assertStatus(403);
    }

    // ── Admin Permissions ─────────────────────────────────────
    public function test_admin_can_access_admin_panel(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertStatus(200);
    }

    public function test_admin_can_access_user_management(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get('/admin/users');
        $response->assertStatus(200);
    }

    public function test_admin_can_access_agent_routes(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get('/properties-create');
        $response->assertStatus(200);
    }
}
