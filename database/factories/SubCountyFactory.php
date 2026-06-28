<?php

namespace Database\Factories;

use App\Models\SubCounty;
use App\Models\County;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubCountyFactory extends Factory
{
    protected $model = SubCounty::class;

    public function definition()
    {
        return [
            'uuid' => $this->faker->uuid(),
            'name' => $this->faker->unique()->city(),
            'code' => 'SC-' . $this->faker->unique()->numerify('##'),
            'county_id' => County::factory(),
            'is_active' => true,
        ];
    }
}
