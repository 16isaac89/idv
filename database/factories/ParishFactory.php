<?php

namespace Database\Factories;

use App\Models\Parish;
use App\Models\SubCounty;
use Illuminate\Database\Eloquent\Factories\Factory;

class ParishFactory extends Factory
{
    protected $model = Parish::class;

    public function definition()
    {
        return [
            'uuid' => $this->faker->uuid(),
            'name' => $this->faker->unique()->city(),
            'code' => 'P-' . $this->faker->unique()->numerify('##'),
            'sub_county_id' => SubCounty::factory(),
            'is_active' => true,
        ];
    }
}
