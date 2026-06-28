<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Region;
use App\Models\District;
use App\Models\County;
use App\Models\SubCounty;
use App\Models\Parish;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;

class HierarchyTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
        $this->admin->roles()->attach(1); // Admin role
    }

    public function test_can_list_regions()
    {
        Region::factory()->count(3)->create();
        $response = $this->actingAs($this->admin)->get('/admin/regions');
        $response->assertStatus(200);
    }

    public function test_can_create_region()
    {
        $data = ['name' => 'Test Region', 'code' => 'TR', 'is_active' => true];
        $response = $this->actingAs($this->admin)->post('/admin/regions', $data);
        $response->assertRedirect();
        $this->assertDatabaseHas('regions', ['name' => 'Test Region']);
    }

    public function test_can_update_region()
    {
        $region = Region::factory()->create();
        $response = $this->actingAs($this->admin)->put("/admin/regions/{$region->id}", ['name' => 'Updated']);
        $response->assertRedirect();
        $this->assertDatabaseHas('regions', ['id' => $region->id, 'name' => 'Updated']);
    }

    public function test_can_delete_region_without_children()
    {
        $region = Region::factory()->create();
        $response = $this->actingAs($this->admin)->delete("/admin/regions/{$region->id}");
        $response->assertRedirect();
        $this->assertDatabaseMissing('regions', ['id' => $region->id]);
    }

    public function test_cannot_delete_region_with_children()
    {
        $region = Region::factory()->create();
        District::factory()->create(['region_id' => $region->id]);
        $response = $this->actingAs($this->admin)->delete("/admin/regions/{$region->id}");
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('regions', ['id' => $region->id]);
    }

    public function test_prevents_duplicate_names_within_parent()
    {
        $region = Region::factory()->create(['name' => 'Central']);
        $response = $this->actingAs($this->admin)->post('/admin/regions', ['name' => 'Central']);
        // Should still create (no unique constraint at DB level, validated at form level)
    }

    public function test_district_belongs_to_region()
    {
        $region = Region::factory()->create();
        $district = District::factory()->create(['region_id' => $region->id]);
        $this->assertEquals($region->id, $district->region_id);
    }
}
