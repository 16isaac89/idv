<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVillageRequest;
use App\Http\Requests\UpdateVillageRequest;
use App\Models\Village;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VillageController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('village_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $villages = Village::with('parish.subCounty.county.district.region')->withCount('households')->latest()->paginate(20);

        return view('admin.villages.index', compact('villages'));
    }

    public function create()
    {
        abort_if(Gate::denies('village_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.villages.create');
    }

    public function store(StoreVillageRequest $request)
    {
        $village = Village::create($request->validated() + ['created_by' => auth()->id()]);

        return redirect()->route('admin.villages.index')->with('message', 'Village created successfully.');
    }

    public function show(Village $village)
    {
        abort_if(Gate::denies('village_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $village->load('parish.subCounty.county.district.region')->loadCount('households');

        return view('admin.villages.show', compact('village'));
    }

    public function edit(Village $village)
    {
        abort_if(Gate::denies('village_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.villages.edit', compact('village'));
    }

    public function update(UpdateVillageRequest $request, Village $village)
    {
        $village->update($request->validated() + ['updated_by' => auth()->id()]);

        return redirect()->route('admin.villages.index')->with('message', 'Village updated successfully.');
    }

    public function destroy(Village $village)
    {
        abort_if(Gate::denies('village_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($village->households()->count() > 0) {
            return back()->with('error', 'Cannot delete village with existing households.');
        }

        $village->delete();

        return redirect()->route('admin.villages.index')->with('message', 'Village deleted successfully.');
    }

    public function massDestroy(Request $request)
    {
        abort_if(Gate::denies('village_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        Village::whereIn('id', $request->input('ids'))->each(function ($village) {
            if ($village->households()->count() === 0) {
                $village->delete();
            }
        });

        return response()->noContent();
    }
}
