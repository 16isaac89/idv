<?php

namespace Database\Factories;

use App\Models\County;
use App\Models\District;
use Illuminate\Database\Eloquent\Factories\Factory;

class CountyFactory extends Factory
{
    protected $model = County::class;

    public function definition()
    {
        return [
            'uuid' => $this->faker->uuid(),
            'name' => $this->faker->unique()->city(),
            'code' => 'CNT-' . $this->faker->unique()->numerify('##'),
            'district_id' => District::factory(),
            'is_active' => true,
        ];
    }
}
