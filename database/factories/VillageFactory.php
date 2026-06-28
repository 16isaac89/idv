<?php

namespace Database\Factories;

use App\Models\Village;
use App\Models\Parish;
use Illuminate\Database\Eloquent\Factories\Factory;

class VillageFactory extends Factory
{
    protected $model = Village::class;

    public function definition()
    {
        return [
            'uuid' => $this->faker->uuid(),
            'name' => $this->faker->unique()->city(),
            'code' => 'V-' . $this->faker->unique()->numerify('##'),
            'parish_id' => Parish::factory(),
            'is_active' => true,
        ];
    }
}
