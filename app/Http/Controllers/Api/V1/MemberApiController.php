<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Individual;
use App\Models\Household;
use App\Http\Requests\StoreIndividualRequest;
use App\Http\Requests\UpdateIndividualRequest;
use App\Http\Resources\IndividualResource;
use Illuminate\Http\Request;

class MemberApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Individual::with('household');
        if ($request->filled('household_id')) {
            $query->where('household_id', $request->household_id);
        }
        return IndividualResource::collection($query->latest()->paginate(20));
    }

    public function store(StoreIndividualRequest $request)
    {
        $individual = Individual::create($request->validated() + [
            'created_by' => auth()->id(),
            'device_id' => $request->header('X-Device-Id'),
        ]);
        return new IndividualResource($individual);
    }

    public function show($uuid)
    {
        $individual = Individual::where('uuid', $uuid)->with('household')->firstOrFail();
        return new IndividualResource($individual);
    }

    public function update(UpdateIndividualRequest $request, $uuid)
    {
        $individual = Individual::where('uuid', $uuid)->firstOrFail();
        $individual->update($request->validated() + [
            'device_id' => $request->header('X-Device-Id'),
        ]);
        return new IndividualResource($individual);
    }

    public function destroy($uuid)
    {
        $individual = Individual::where('uuid', $uuid)->firstOrFail();
        $individual->delete();
        return response()->json(['message' => 'Individual deleted.']);
    }
}
