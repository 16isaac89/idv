<?php

namespace Database\Factories;

use App\Models\Region;
use Illuminate\Database\Eloquent\Factories\Factory;

class RegionFactory extends Factory
{
    protected $model = Region::class;

    public function definition()
    {
        return [
            'uuid' => $this->faker->uuid(),
            'name' => $this->faker->unique()->city(),
            'code' => strtoupper($this->faker->randomLetter() . $this->faker->randomLetter()),
            'is_active' => true,
        ];
    }
}
