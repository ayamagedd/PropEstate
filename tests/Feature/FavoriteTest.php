<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Property;
use App\Models\Favorite;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoriteTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_toggle_favorite(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $agent = User::factory()->create(['role' => 'agent', 'is_admin' => false, 'is_active' => true]);
        $property = Property::factory()->create(['user_id' => $agent->id, 'status' => 'approved']);

        // Add favorite
        $response = $this->actingAs($user)->post('/favorites/toggle', [
            'property_id' => $property->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('favorites', [
            'user_id'     => $user->id,
            'property_id' => $property->id,
        ]);

        // Remove favorite
        $response = $this->actingAs($user)->post('/favorites/toggle', [
            'property_id' => $property->id,
        ]);

        $this->assertDatabaseMissing('favorites', [
            'user_id'     => $user->id,
            'property_id' => $property->id,
        ]);
    }

    public function test_guest_cannot_toggle_favorite(): void
    {
        $agent = User::factory()->create(['role' => 'agent', 'is_admin' => false, 'is_active' => true]);
        $property = Property::factory()->create(['user_id' => $agent->id, 'status' => 'approved']);

        $response = $this->post('/favorites/toggle', [
            'property_id' => $property->id,
        ]);

        $response->assertRedirect('/login');
    }

    public function test_favorites_page_loads(): void
    {
        $user = User::factory()->create(['is_active' => true]);

        $response = $this->actingAs($user)->get('/dashboard/favorites');
        $response->assertStatus(200);
    }
}
