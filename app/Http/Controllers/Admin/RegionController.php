<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRegionRequest;
use App\Http\Requests\UpdateRegionRequest;
use App\Models\Region;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RegionController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('region_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $regions = Region::withCount('districts')->latest()->paginate(20);

        return view('admin.regions.index', compact('regions'));
    }

    public function create()
    {
        abort_if(Gate::denies('region_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.regions.create');
    }

    public function store(StoreRegionRequest $request)
    {
        $region = Region::create($request->validated() + ['created_by' => auth()->id()]);

        return redirect()->route('admin.regions.index')->with('message', 'Region created successfully.');
    }

    public function show(Region $region)
    {
        abort_if(Gate::denies('region_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $region->loadCount('districts');

        return view('admin.regions.show', compact('region'));
    }

    public function edit(Region $region)
    {
        abort_if(Gate::denies('region_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.regions.edit', compact('region'));
    }

    public function update(UpdateRegionRequest $request, Region $region)
    {
        $region->update($request->validated() + ['updated_by' => auth()->id()]);

        return redirect()->route('admin.regions.index')->with('message', 'Region updated successfully.');
    }

    public function destroy(Region $region)
    {
        abort_if(Gate::denies('region_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($region->districts()->count() > 0) {
            return back()->with('error', 'Cannot delete region with existing districts.');
        }

        $region->delete();

        return redirect()->route('admin.regions.index')->with('message', 'Region deleted successfully.');
    }

    public function massDestroy(Request $request)
    {
        abort_if(Gate::denies('region_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        Region::whereIn('id', $request->input('ids'))->each(function ($region) {
            if ($region->districts()->count() === 0) {
                $region->delete();
            }
        });

        return response()->noContent();
    }
}
