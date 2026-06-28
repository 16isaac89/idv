<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Household;
use App\Models\Individual;
use Illuminate\Support\Facades\DB;

class DashboardApiController extends Controller
{
    public function summary()
    {
        return response()->json([
            'total_households' => Household::count(),
            'total_individuals' => Individual::count(),
            'new_voters' => Individual::where('voter_status', true)->where('voter_category', 'new_voter')->count(),
            'old_voters' => Individual::where('voter_status', true)->where('voter_category', 'old_voter')->count(),
            'with_nin' => Individual::where('has_nin', true)->count(),
            'without_nin' => Individual::where('has_nin', false)->count(),
            'pending_sync' => Household::where('sync_status', 'pending')->count(),
            'flagged' => Household::where('status', 'flagged')->count(),
            'approved' => Household::where('status', 'approved')->count(),
            'under_review' => Household::where('status', 'under_review')->count(),
        ]);
    }
}
