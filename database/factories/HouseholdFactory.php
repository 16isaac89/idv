<?php

namespace Database\Factories;

use App\Models\Household;
use App\Models\Village;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class HouseholdFactory extends Factory
{
    protected $model = Household::class;

    public function definition()
    {
        $village = Village::factory()->create();
        $parish = $village->parish;
        $subCounty = $parish->subCounty;
        $county = $subCounty->county;
        $district = $county->district;
        $region = $district->region;

        return [
            'uuid' => (string) Str::uuid(),
            'household_code' => 'HH-' . strtoupper(Str::random(8)),
            'region_id' => $region->id,
            'district_id' => $district->id,
            'county_id' => $county->id,
            'sub_county_id' => $subCounty->id,
            'parish_id' => $parish->id,
            'village_id' => $village->id,
            'household_head_name' => $this->faker->name(),
            'household_size' => $this->faker->numberBetween(1, 12),
            'latitude' => $this->faker->latitude(-1.5, 4.5),
            'longitude' => $this->faker->longitude(29.5, 35.5),
            'consent_captured' => true,
            'consent_method' => 'verbal',
            'status' => 'draft',
            'sync_status' => 'pending',
        ];
    }
}
