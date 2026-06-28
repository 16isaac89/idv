<?php

namespace App\Providers;

use App\Models\Region;
use App\Models\District;
use App\Models\County;
use App\Models\SubCounty;
use App\Models\Parish;
use App\Models\Village;
use App\Models\Household;
use App\Models\Individual;
use App\Policies\RegionPolicy;
use App\Policies\DistrictPolicy;
use App\Policies\CountyPolicy;
use App\Policies\SubCountyPolicy;
use App\Policies\ParishPolicy;
use App\Policies\VillagePolicy;
use App\Policies\HouseholdPolicy;
use App\Policies\IndividualPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Region::class => RegionPolicy::class,
        District::class => DistrictPolicy::class,
        County::class => CountyPolicy::class,
        SubCounty::class => SubCountyPolicy::class,
        Parish::class => ParishPolicy::class,
        Village::class => VillagePolicy::class,
        Household::class => HouseholdPolicy::class,
        Individual::class => IndividualPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();

        Gate::before(function ($user, $ability) {
            if ($user->is_admin) {
                return true;
            }
        });
    }
}
