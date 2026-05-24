<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyApprovalTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $agent;
    private Property $property;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'is_admin' => true,
            'role'     => 'admin',
        ]);

        $this->agent = User::factory()->create([
            'is_admin' => false,
            'role'     => 'user',
        ]);

        $this->property = Property::factory()->create([
            'user_id' => $this->agent->id,
            'status'  => 'pending',
        ]);
    }

    public function test_admin_can_approve_property(): void
    {
        $this->actingAs($this->admin)
             ->post("/admin/properties/approve/{$this->property->id}")
             ->assertRedirect();

        $this->assertDatabaseHas('properties', [
            'id'     => $this->property->id,
            'status' => 'approved',
        ]);
    }

    public function test_admin_can_reject_property_with_notes(): void
    {
        $this->actingAs($this->admin)
             ->post("/admin/properties/reject/{$this->property->id}", [
                 'rejection_notes' => 'Images are blurry and description is insufficient.',
             ])
             ->assertRedirect();

        $this->assertDatabaseHas('properties', [
            'id'     => $this->property->id,
            'status' => 'rejected',
        ]);
    }

    public function test_rejection_requires_notes(): void
    {
        $this->actingAs($this->admin)
             ->post("/admin/properties/reject/{$this->property->id}", [
                 'rejection_notes' => '',
             ])
             ->assertSessionHasErrors('rejection_notes');
    }

    public function test_non_admin_cannot_access_approval_panel(): void
    {
        $this->actingAs($this->agent)
             ->get('/admin/properties/pending')
             ->assertStatus(403);
    }

    public function test_unauthenticated_user_redirected_from_admin(): void
    {
        $this->get('/admin/properties/pending')
             ->assertRedirect('/login');
    }

    public function test_image_upload_rejects_non_image_mime(): void
    {
        $this->actingAs($this->agent);

        $fakeFile = \Illuminate\Http\UploadedFile::fake()->create('malware.php', 100, 'application/x-php');

        $response = $this->post('/properties', [
            'title'         => 'Test Property',
            'description'   => 'Test description for this property.',
            'price'         => 500000,
            'area_sqft'     => 1000,
            'property_type' => 'house',
            'address'       => '123 Test St',
            'latitude'      => 40.7128,
            'longitude'     => -74.0060,
            'images'        => [$fakeFile],
        ]);

        $response->assertSessionHasErrors('images.0');
    }
}
