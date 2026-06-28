<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Household;
use App\Models\Individual;
use App\Http\Requests\StoreHouseholdRequest;
use App\Http\Requests\UpdateHouseholdRequest;
use App\Http\Resources\HouseholdResource;
use Illuminate\Http\Request;

class HouseholdApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Household::with(['region', 'district', 'county', 'subCounty', 'parish', 'village', 'individuals'])
            ->withCount('individuals');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('village_id')) {
            $query->where('village_id', $request->village_id);
        }

        $households = $query->latest()->paginate(20);
        return HouseholdResource::collection($households);
    }

    public function store(StoreHouseholdRequest $request)
    {
        $household = Household::create($request->validated() + [
            'created_by' => auth()->id(),
            'device_id' => $request->header('X-Device-Id'),
            'status' => 'draft',
        ]);
        return new HouseholdResource($household);
    }

    public function show($uuid)
    {
        $household = Household::where('uuid', $uuid)
            ->with(['region', 'district', 'county', 'subCounty', 'parish', 'village', 'individuals', 'statusLogs.changedBy'])
            ->firstOrFail();
        return new HouseholdResource($household);
    }

    public function update(UpdateHouseholdRequest $request, $uuid)
    {
        $household = Household::where('uuid', $uuid)->firstOrFail();
        $household->update($request->validated() + [
            'device_id' => $request->header('X-Device-Id'),
        ]);
        return new HouseholdResource($household);
    }

    public function destroy($uuid)
    {
        $household = Household::where('uuid', $uuid)->firstOrFail();
        $household->delete();
        return response()->json(['message' => 'Household deleted.']);
    }
}
