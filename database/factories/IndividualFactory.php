<?php

namespace Database\Factories;

use App\Models\Individual;
use App\Models\Household;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class IndividualFactory extends Factory
{
    protected $model = Individual::class;

    public function definition()
    {
        $age = $this->faker->numberBetween(0, 100);
        $ageGroup = 'child';
        $ageBand = '0_11';

        if ($age <= 11) { $ageGroup = 'child'; $ageBand = '0_11'; }
        elseif ($age <= 17) { $ageGroup = 'teen'; $ageBand = '12_17'; }
        elseif ($age <= 30) { $ageGroup = 'youth'; $ageBand = '18_30'; }
        elseif ($age <= 45) { $ageGroup = 'adult'; $ageBand = '31_45'; }
        elseif ($age <= 69) { $ageGroup = 'adult'; $ageBand = '46_69'; }
        else { $ageGroup = 'elderly'; $ageBand = '70_100'; }

        return [
            'uuid' => (string) Str::uuid(),
            'household_id' => Household::factory(),
            'full_name' => $this->faker->name(),
            'sex' => $this->faker->randomElement(['male', 'female']),
            'age' => $age,
            'age_group' => $ageGroup,
            'age_band' => $ageBand,
            'relationship_to_head' => $this->faker->randomElement(['head', 'spouse', 'child', 'parent', 'sibling', 'other']),
            'education_level' => $this->faker->randomElement(['none', 'primary', 'secondary', 'university']),
            'employment_status' => $this->faker->randomElement(['employer', 'employee', 'unemployed']),
            'voter_status' => $this->faker->boolean(),
            'voter_category' => $this->faker->randomElement(['new_voter', 'old_voter', 'not_eligible', 'unknown']),
            'has_nin' => $this->faker->boolean(),
        ];
    }
}
