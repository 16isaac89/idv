<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Household;
use App\Models\Individual;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportApiController extends Controller
{
    public function households(Request $request)
    {
        $query = Household::with(['region', 'district', 'county', 'subCounty', 'parish', 'village']);
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('region_id')) $query->where('region_id', $request->region_id);
        if ($request->filled('district_id')) $query->where('district_id', $request->district_id);
        if ($request->filled('from_date')) $query->whereDate('created_at', '>=', $request->from_date);
        if ($request->filled('to_date')) $query->whereDate('created_at', '<=', $request->to_date);
        return response()->json($query->latest()->paginate(50));
    }

    public function individuals(Request $request)
    {
        $query = Individual::with('household');
        if ($request->filled('sex')) $query->where('sex', $request->sex);
        if ($request->filled('age_group')) $query->where('age_group', $request->age_group);
        if ($request->filled('voter_status')) $query->where('voter_status', $request->boolean('voter_status'));
        return response()->json($query->latest()->paginate(50));
    }

    public function voters(Request $request)
    {
        $query = Individual::where('voter_status', true)->with('household');
        if ($request->filled('voter_category')) $query->where('voter_category', $request->voter_category);
        return response()->json($query->latest()->paginate(50));
    }

    public function duplicates(Request $request)
    {
        $duplicates = Individual::select('nin_hash', DB::raw('count(*) as count'))
            ->whereNotNull('nin_hash')
            ->groupBy('nin_hash')
            ->having('count', '>', 1)
            ->get();
        return response()->json($duplicates);
    }
}
