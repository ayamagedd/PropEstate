<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GeospatialSearchTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_polygon_search_returns_inside_properties(): void
    {
        // Property inside Manhattan (approx)
        Property::factory()->create([
            'user_id'  => $this->user->id,
            'status'   => 'approved',
            'latitude' => 40.7580,
            'longitude'=> -73.9855,
        ]);

        // Property in Brooklyn (outside polygon)
        Property::factory()->create([
            'user_id'  => $this->user->id,
            'status'   => 'approved',
            'latitude' => 40.6501,
            'longitude'=> -73.9496,
        ]);

        // Polygon around Manhattan
        $polygon = [
            ['lat' => 40.700, 'lng' => -74.020],
            ['lat' => 40.700, 'lng' => -73.910],
            ['lat' => 40.810, 'lng' => -73.910],
            ['lat' => 40.810, 'lng' => -74.020],
        ];

        $response = $this->postJson('/api/properties/geosearch', [
            'polygon' => $polygon,
        ]);

        $response->assertOk();
        $data = $response->json();
        $this->assertCount(1, $data);
        $this->assertEqualsWithDelta(40.7580, $data[0]['latitude'], 0.001);
    }

    public function test_radius_search_returns_nearby_properties(): void
    {
        // Property ~5km from reference point
        Property::factory()->create([
            'user_id'  => $this->user->id,
            'status'   => 'approved',
            'latitude' => 40.7614,
            'longitude'=> -73.9776,
        ]);

        // Property ~50km away
        Property::factory()->create([
            'user_id'  => $this->user->id,
            'status'   => 'approved',
            'latitude' => 41.2000,
            'longitude'=> -74.5000,
        ]);

        $response = $this->postJson('/api/properties/geosearch', [
            'lat'    => 40.7580,
            'lng'    => -73.9855,
            'radius' => 10,
        ]);

        $response->assertOk();
        $data = $response->json();
        $this->assertCount(1, $data);
    }

    public function test_geosearch_rejects_invalid_coordinates(): void
    {
        $response = $this->postJson('/api/properties/geosearch', [
            'lat' => 999,   // Invalid
            'lng' => -73.98,
        ]);

        $response->assertStatus(422);
    }

    public function test_polygon_with_fewer_than_3_points_rejected(): void
    {
        $response = $this->postJson('/api/properties/geosearch', [
            'polygon' => [
                ['lat' => 40.0, 'lng' => -74.0],
                ['lat' => 41.0, 'lng' => -73.0],
            ],
        ]);

        $response->assertStatus(422);
    }
}
