<?php

namespace Database\Seeders;

use App\Models\Household;
use App\Models\Individual;
use App\Models\User;
use App\Models\Village;
use App\Models\Region;
use App\Models\District;
use App\Models\County;
use App\Models\SubCounty;
use App\Models\Parish;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SampleHouseholdSeeder extends Seeder
{
    public function run()
    {
        $villages = Village::all();
        if ($villages->isEmpty()) {
            return;
        }

        $enumerator = User::where('email', 'enumerator@idv.gov.ug')->first();
        $statuses = ['draft', 'synced', 'under_review', 'approved', 'flagged', 'correction_required'];
        $sexOptions = ['male', 'female'];
        $relationships = ['head', 'spouse', 'child', 'parent', 'sibling', 'other'];
        $educationLevels = ['none', 'dropout', 'primary', 'secondary', 'university', 'masters'];
        $employmentStatuses = ['employer', 'employee', 'unemployed', 'not_interested'];
        $healthStatuses = ['abled', 'disabled', 'refugee', 'immigrant'];
        $voterCategories = ['new_voter', 'old_voter', 'not_eligible', 'unknown'];
        $waterSources = ['borehole', 'protected_well', 'piped', 'pumped', 'other'];
        $energySources = ['solar', 'firewood', 'electricity', 'biogas', 'other'];
        $landTenures = ['customary', 'freehold', 'leasehold', 'renting'];
        $incomeActivities = ['agriculture', 'trade', 'formal_employment', 'artisan', 'other'];
        $surnames = ['Ochieng', 'Namukisa', 'Kiggundu', 'Mugisha', 'Odong', 'Nalubwama', 'Ssemwogerere', 'Namutebi', 'Kizza', 'Auma'];
        $firstnames = ['James', 'Mary', 'John', 'Grace', 'Peter', 'Sarah', 'David', 'Agnes', 'Joseph', 'Florence', 'Robert', 'Betty', 'Michael', 'Rose', 'Charles'];

        foreach (range(1, 50) as $i) {
            $village = $villages->random();
            $parish = $village->parish;
            $subCounty = $parish->subCounty;
            $county = $subCounty->county;
            $district = $county->district;
            $region = $district->region;

            $headSurname = $surnames[array_rand($surnames)];
            $headFirst = $firstnames[array_rand($firstnames)];
            $headName = $headFirst . ' ' . $headSurname;

            $phone = '+2567' . rand(10000000, 99999999);
            $lat = -1.5 + (mt_rand(0, 3000000) / 1000000);
            $lng = 29.5 + (mt_rand(0, 6000000) / 1000000);
            $status = $statuses[array_rand($statuses)];
            $hhSize = rand(2, 12);

            $household = Household::create([
                'uuid' => (string) Str::uuid(),
                'household_code' => 'HH-' . strtoupper(Str::random(8)),
                'region_id' => $region->id,
                'district_id' => $district->id,
                'county_id' => $county->id,
                'sub_county_id' => $subCounty->id,
                'parish_id' => $parish->id,
                'village_id' => $village->id,
                'household_head_name' => $headName,
                'household_head_phone' => $phone,
                'household_size' => $hhSize,
                'latitude' => $lat,
                'longitude' => $lng,
                'gps_accuracy' => mt_rand(500, 5000) / 100,
                'consent_captured' => true,
                'consent_method' => 'verbal',
                'consent_at' => now()->subDays(rand(0, 30)),
                'water_source' => $waterSources[array_rand($waterSources)],
                'energy_source' => $energySources[array_rand($energySources)],
                'land_tenure' => $landTenures[array_rand($landTenures)],
                'primary_income_activity' => $incomeActivities[array_rand($incomeActivities)],
                'fishing_activity' => (bool) rand(0, 1),
                'meals_per_day' => rand(1, 4),
                'vulnerability_indicators' => rand(0, 1) ? ['orphan', 'elderly'] : null,
                'asset_ownership' => ['land', 'phone', 'radio'],
                'status' => $status,
                'sync_status' => $status === 'draft' ? 'pending' : 'synced',
                'created_by' => $enumerator ? $enumerator->id : null,
            ]);

            // Add head as individual
            Individual::create([
                'uuid' => (string) Str::uuid(),
                'household_id' => $household->id,
                'full_name' => $headName,
                'sex' => $sexOptions[array_rand($sexOptions)],
                'age' => rand(25, 70),
                'relationship_to_head' => 'head',
                'education_level' => $educationLevels[array_rand($educationLevels)],
                'employment_status' => $employmentStatuses[array_rand($employmentStatuses)],
                'body_health_status' => $healthStatuses[array_rand($healthStatuses)],
                'voter_status' => (bool) rand(0, 1),
                'voter_category' => $voterCategories[array_rand($voterCategories)],
                'has_nin' => (bool) rand(0, 1),
                'created_by' => $enumerator ? $enumerator->id : null,
            ]);

            // Add family members
            $memberCount = min($hhSize - 1, rand(1, 5));
            foreach (range(1, $memberCount) as $j) {
                $memberFirst = $firstnames[array_rand($firstnames)];
                $relationship = $relationships[array_rand($relationships)];
                if ($relationship === 'head') {
                    $relationship = $relationships[array_rand(['spouse', 'child', 'parent'])];
                }

                $age = match($relationship) {
                    'spouse' => rand(20, 65),
                    'child' => rand(1, 25),
                    'parent' => rand(50, 80),
                    'sibling' => rand(15, 50),
                    default => rand(10, 40),
                };

                Individual::create([
                    'uuid' => (string) Str::uuid(),
                    'household_id' => $household->id,
                    'full_name' => $memberFirst . ' ' . $headSurname,
                    'sex' => $sexOptions[array_rand($sexOptions)],
                    'age' => $age,
                    'relationship_to_head' => $relationship,
                    'education_level' => $educationLevels[array_rand($educationLevels)],
                    'employment_status' => $employmentStatuses[array_rand($employmentStatuses)],
                    'body_health_status' => $healthStatuses[array_rand($healthStatuses)],
                    'voter_status' => (bool) rand(0, 1),
                    'voter_category' => $voterCategories[array_rand($voterCategories)],
                    'has_nin' => (bool) rand(0, 1),
                    'created_by' => $enumerator ? $enumerator->id : null,
                ]);
            }
        }
    }
}
