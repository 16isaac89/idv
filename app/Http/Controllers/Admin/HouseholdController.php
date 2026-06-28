<?php

namespace App\Http\Controllers\Admin;

use App\Models\Household;
use App\Models\Individual;
use App\Models\Region;
use App\Models\District;
use App\Models\County;
use App\Models\SubCounty;
use App\Models\Parish;
use App\Models\Village;
use App\Http\Requests\StoreHouseholdRequest;
use App\Http\Requests\UpdateHouseholdRequest;
use Illuminate\Http\Request;
use Gate;
use Symfony\Component\HttpFoundation\Response;

class HouseholdController
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('household_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $query = Household::with(['region', 'district', 'county', 'subCounty', 'parish', 'village', 'createdBy'])
            ->withCount('individuals');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('region_id')) {
            $query->where('region_id', $request->region_id);
        }
        if ($request->filled('district_id')) {
            $query->where('district_id', $request->district_id);
        }
        if ($request->filled('village_id')) {
            $query->where('village_id', $request->village_id);
        }

        $households = $query->latest()->paginate(20);
        return view('admin.households.index', compact('households'));
    }

    public function create()
    {
        abort_if(Gate::denies('household_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $regions = Region::where('is_active', true)->orderBy('name')->get();
        return view('admin.households.create', compact('regions'));
    }

    public function store(StoreHouseholdRequest $request)
    {
        $household = Household::create($request->validated() + [
            'created_by' => auth()->id(),
            'status' => 'draft',
        ]);
        return redirect()->route('admin.households.index')->with('message', 'Household created successfully.');
    }

    public function show(Household $household)
    {
        abort_if(Gate::denies('household_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $household->load([
            'region', 'district', 'county', 'subCounty', 'parish', 'village',
            'individuals', 'statusLogs.changedBy', 'createdBy', 'reviewedBy', 'approvedBy',
        ]);
        return view('admin.households.show', compact('household'));
    }

    public function edit(Household $household)
    {
        abort_if(Gate::denies('household_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $regions = Region::where('is_active', true)->orderBy('name')->get();
        $districts = District::where('region_id', $household->region_id)->where('is_active', true)->get();
        $counties = County::where('district_id', $household->district_id)->where('is_active', true)->get();
        $subCounties = SubCounty::where('county_id', $household->county_id)->where('is_active', true)->get();
        $parishes = Parish::where('sub_county_id', $household->sub_county_id)->where('is_active', true)->get();
        $villages = Village::where('parish_id', $household->parish_id)->where('is_active', true)->get();
        return view('admin.households.edit', compact('household', 'regions', 'districts', 'counties', 'subCounties', 'parishes', 'villages'));
    }

    public function update(UpdateHouseholdRequest $request, Household $household)
    {
        $household->update($request->validated() + ['updated_by' => auth()->id()]);
        return redirect()->route('admin.households.index')->with('message', 'Household updated successfully.');
    }

    public function destroy(Household $household)
    {
        abort_if(Gate::denies('household_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $household->delete();
        return redirect()->route('admin.households.index')->with('message', 'Household deleted successfully.');
    }

    public function massDestroy(Request $request)
    {
        abort_if(Gate::denies('household_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        Household::whereIn('id', $request->input('ids'))->each(function ($h) {
            $h->delete();
        });
        return response()->noContent();
    }
}
