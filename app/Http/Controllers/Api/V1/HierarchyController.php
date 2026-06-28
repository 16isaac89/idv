<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Region;
use App\Models\District;
use App\Models\County;
use App\Models\SubCounty;
use App\Models\Parish;
use App\Models\Village;
use App\Http\Resources\RegionResource;
use App\Http\Resources\DistrictResource;
use App\Http\Resources\CountyResource;
use App\Http\Resources\SubCountyResource;
use App\Http\Resources\ParishResource;
use App\Http\Resources\VillageResource;
use Illuminate\Http\Request;

class HierarchyController extends Controller
{
    public function regions()
    {
        return RegionResource::collection(Region::where('is_active', true)->orderBy('name')->get());
    }

    public function districts(Request $request)
    {
        $query = District::where('is_active', true)->orderBy('name');
        if ($request->filled('region_id')) {
            $query->where('region_id', $request->region_id);
        }
        return DistrictResource::collection($query->get());
    }

    public function counties(Request $request)
    {
        $query = County::where('is_active', true)->orderBy('name');
        if ($request->filled('district_id')) {
            $query->where('district_id', $request->district_id);
        }
        return CountyResource::collection($query->get());
    }

    public function subCounties(Request $request)
    {
        $query = SubCounty::where('is_active', true)->orderBy('name');
        if ($request->filled('county_id')) {
            $query->where('county_id', $request->county_id);
        }
        return SubCountyResource::collection($query->get());
    }

    public function parishes(Request $request)
    {
        $query = Parish::where('is_active', true)->orderBy('name');
        if ($request->filled('sub_county_id')) {
            $query->where('sub_county_id', $request->sub_county_id);
        }
        return ParishResource::collection($query->get());
    }

    public function villages(Request $request)
    {
        $query = Village::where('is_active', true)->orderBy('name');
        if ($request->filled('parish_id')) {
            $query->where('parish_id', $request->parish_id);
        }
        return VillageResource::collection($query->get());
    }

    public function assigned(Request $request)
    {
        $user = $request->user();
        $assignments = $user->locationAssignments()->where('is_active', true)->get();

        $result = [
            'regions' => [], 'districts' => [], 'counties' => [],
            'sub_counties' => [], 'parishes' => [], 'villages' => [],
        ];

        foreach ($assignments as $assignment) {
            if ($assignment->region_id) {
                $result['regions'][] = $assignment->region;
            }
            if ($assignment->district_id) {
                $result['districts'][] = $assignment->district;
            }
            if ($assignment->county_id) {
                $result['counties'][] = $assignment->county;
            }
            if ($assignment->sub_county_id) {
                $result['sub_counties'][] = $assignment->subCounty;
            }
            if ($assignment->parish_id) {
                $result['parishes'][] = $assignment->parish;
            }
            if ($assignment->village_id) {
                $result['villages'][] = $assignment->village;
            }
        }

        return response()->json($result);
    }
}
