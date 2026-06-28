<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Household;
use App\Models\Individual;
use App\Models\Region;
use App\Models\District;
use App\Models\County;
use App\Models\SubCounty;
use App\Models\Parish;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SyncTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $village;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->user->roles()->attach(1);

        $region = Region::factory()->create();
        $district = District::factory()->create(['region_id' => $region->id]);
        $county = County::factory()->create(['district_id' => $district->id]);
        $subCounty = SubCounty::factory()->create(['county_id' => $county->id]);
        $parish = Parish::factory()->create(['sub_county_id' => $subCounty->id]);
        $this->village = Village::factory()->create(['parish_id' => $parish->id]);
    }

    public function test_sync_upload_creates_new_record()
    {
        $records = [
            [
                'uuid' => \Str::uuid(),
                'record_type' => 'household',
                'action' => 'create',
                'payload' => [
                    'household_head_name' => 'Sync Test',
                    'household_size' => 3,
                    'region_id' => $this->village->parish->subCounty->county->district->region_id,
                    'district_id' => $this->village->parish->subCounty->county->district_id,
                    'county_id' => $this->village->parish->subCounty->county_id,
                    'sub_county_id' => $this->village->parish->sub_county_id,
                    'parish_id' => $this->village->parish_id,
                    'village_id' => $this->village->id,
                ],
            ],
        ];

        $response = $this->actingAs($this->user)->postJson('/api/v1/sync/upload', [
            'records' => $records,
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['results']);
    }

    public function test_sync_upload_updates_existing_draft()
    {
        $household = Household::factory()->create([
            'status' => 'draft',
            'household_head_name' => 'Original Name',
        ]);

        $records = [
            [
                'uuid' => $household->uuid,
                'record_type' => 'household',
                'action' => 'update',
                'payload' => [
                    'household_head_name' => 'Updated Name',
                ],
            ],
        ];

        $response = $this->actingAs($this->user)->postJson('/api/v1/sync/upload', [
            'records' => $records,
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('households', [
            'uuid' => $household->uuid,
            'household_head_name' => 'Updated Name',
        ]);
    }

    public function test_sync_upload_rejects_approved_record()
    {
        $household = Household::factory()->create([
            'status' => 'approved',
        ]);

        $records = [
            [
                'uuid' => $household->uuid,
                'record_type' => 'household',
                'action' => 'update',
                'payload' => ['household_head_name' => 'Should Fail'],
            ],
        ];

        $response = $this->actingAs($this->user)->postJson('/api/v1/sync/upload', [
            'records' => $records,
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('households', [
            'uuid' => $household->uuid,
            'household_head_name' => $household->household_head_name,
        ]);
    }

    public function test_individual_nin_format_validation()
    {
        // Valid 14-char alphanumeric NIN
        $individual = Individual::factory()->make(['nin' => 'CM8901234567AB']);
        $individual->save();
        $this->assertNotNull($individual->nin_hash);

        // Invalid NIN (too short)
        $this->expectException(\Illuminate\Validation\ValidationException::class);
        $this->actingAs($this->user)->postJson('/api/v1/households/' . $household->uuid . '/members', [
            'full_name' => 'Test',
            'sex' => 'male',
            'age' => 25,
            'relationship_to_head' => 'child',
            'nin' => 'SHORT',
        ]);
    }
}
