<?php

namespace App\Http\Controllers\Admin;

use App\Models\Household;
use App\Models\Individual;
use App\Models\User;
use App\Models\Region;
use App\Models\SyncQueue;
use Illuminate\Support\Facades\DB;

class HomeController
{
    public function index()
    {
        $totalHouseholds = Household::count();
        $totalIndividuals = Individual::count();
        $newVoters = Individual::where('voter_status', true)->where('voter_category', 'new_voter')->count();
        $oldVoters = Individual::where('voter_status', true)->where('voter_category', 'old_voter')->count();
        $withNin = Individual::where('has_nin', true)->count();
        $withoutNin = Individual::where('has_nin', false)->count();
        $pendingSync = Household::where('sync_status', 'pending')->count();
        $flaggedRecords = Household::where('status', 'flagged')->count();

        $ageGroupDistribution = Individual::select('age_group', DB::raw('count(*) as count'))
            ->groupBy('age_group')->get();
        $sexBreakdown = Individual::select('sex', DB::raw('count(*) as count'))
            ->groupBy('sex')->get();
        $educationLevels = Individual::select('education_level', DB::raw('count(*) as count'))
            ->whereNotNull('education_level')->groupBy('education_level')->get();
        $employmentStatus = Individual::select('employment_status', DB::raw('count(*) as count'))
            ->whereNotNull('employment_status')->groupBy('employment_status')->get();
        $householdStatus = Household::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')->get();
        $enumeratorPerformance = User::withCount(['households' => function ($q) {
            $q->whereDate('created_at', today());
        }])->whereHas('roles', function ($q) {
            $q->where('title', 'Village Enumerator');
        })->get();

        // GPS coverage: bounding box and captured count per district.
        $gpsCoverage = Household::select(
                'district_id',
                DB::raw('count(*) as total'),
                DB::raw('sum(case when latitude is not null and longitude is not null then 1 else 0 end) as with_gps'),
                DB::raw('min(latitude) as min_lat'),
                DB::raw('max(latitude) as max_lat'),
                DB::raw('min(longitude) as min_lng'),
                DB::raw('max(longitude) as max_lng')
            )
            ->with('district:id,name')
            ->groupBy('district_id')
            ->get();

        return view('home', compact(
            'totalHouseholds', 'totalIndividuals', 'newVoters', 'oldVoters',
            'withNin', 'withoutNin', 'pendingSync', 'flaggedRecords',
            'ageGroupDistribution', 'sexBreakdown', 'educationLevels',
            'employmentStatus', 'householdStatus', 'enumeratorPerformance',
            'gpsCoverage'
        ));
    }
}
