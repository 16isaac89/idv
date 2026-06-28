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

class HouseholdTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $region;
    protected $district;
    protected $county;
    protected $subCounty;
    protected $parish;
    protected $village;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
        $this->admin->roles()->attach(1);

        $this->region = Region::factory()->create();
        $this->district = District::factory()->create(['region_id' => $this->region->id]);
        $this->county = County::factory()->create(['district_id' => $this->district->id]);
        $this->subCounty = SubCounty::factory()->create(['county_id' => $this->county->id]);
        $this->parish = Parish::factory()->create(['sub_county_id' => $this->subCounty->id]);
        $this->village = Village::factory()->create(['parish_id' => $this->parish->id]);
    }

    public function test_can_create_household()
    {
        $data = [
            'region_id' => $this->region->id,
            'district_id' => $this->district->id,
            'county_id' => $this->county->id,
            'sub_county_id' => $this->subCounty->id,
            'parish_id' => $this->parish->id,
            'village_id' => $this->village->id,
            'household_head_name' => 'John Doe',
            'household_size' => 5,
            'consent_captured' => true,
            'consent_method' => 'verbal',
            'latitude' => 0.3476,
            'longitude' => 32.5825,
        ];
        $response = $this->actingAs($this->admin)->post('/admin/households', $data);
        $response->assertRedirect();
        $this->assertDatabaseHas('households', ['household_head_name' => 'John Doe']);
    }

    public function test_household_status_workflow()
    {
        $household = Household::factory()->create([
            'region_id' => $this->region->id,
            'district_id' => $this->district->id,
            'county_id' => $this->county->id,
            'sub_county_id' => $this->subCounty->id,
            'parish_id' => $this->parish->id,
            'village_id' => $this->village->id,
            'status' => 'draft',
        ]);

        // draft -> synced
        $this->assertTrue($household->transitionTo('synced'));
        $this->assertEquals('synced', $household->fresh()->status);

        // synced -> under_review
        $this->assertTrue($household->transitionTo('under_review'));
        $this->assertEquals('under_review', $household->fresh()->status);

        // under_review -> approved
        $this->assertTrue($household->transitionTo('approved', null, $this->admin->id));
        $this->assertEquals('approved', $household->fresh()->status);
    }

    public function test_invalid_status_transition_fails()
    {
        $household = Household::factory()->create(['status' => 'draft']);
        $this->assertFalse($household->transitionTo('approved'));
        $this->assertEquals('draft', $household->fresh()->status);
    }

    public function test_status_transition_creates_log()
    {
        $household = Household::factory()->create(['status' => 'draft']);
        $household->transitionTo('synced');
        $this->assertDatabaseHas('household_status_logs', [
            'household_id' => $household->id,
            'from_status' => 'draft',
            'to_status' => 'synced',
        ]);
    }

    public function test_gps_validation_bounds()
    {
        // Valid GPS
        $data = [
            'region_id' => $this->region->id,
            'district_id' => $this->district->id,
            'county_id' => $this->county->id,
            'sub_county_id' => $this->subCounty->id,
            'parish_id' => $this->parish->id,
            'village_id' => $this->village->id,
            'household_head_name' => 'Test',
            'household_size' => 1,
            'consent_captured' => true,
            'latitude' => 0.5,
            'longitude' => 32.5,
        ];
        $response = $this->actingAs($this->admin)->post('/admin/households', $data);
        $response->assertRedirect();
    }

    public function test_individual_age_group_derivation()
    {
        $individual = Individual::factory()->make(['age' => 5]);
        $individual->save();
        $this->assertEquals('child', $individual->age_group);
        $this->assertEquals('0_11', $individual->age_band);

        $individual->age = 25;
        $individual->save();
        $this->assertEquals('youth', $individual->age_group);
        $this->assertEquals('18_30', $individual->age_band);

        $individual->age = 75;
        $individual->save();
        $this->assertEquals('elderly', $individual->age_group);
        $this->assertEquals('70_100', $individual->age_band);
    }
}
