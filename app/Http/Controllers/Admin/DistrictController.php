<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDistrictRequest;
use App\Http\Requests\UpdateDistrictRequest;
use App\Models\District;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DistrictController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('district_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $districts = District::with('region')->withCount('counties')->latest()->paginate(20);

        return view('admin.districts.index', compact('districts'));
    }

    public function create()
    {
        abort_if(Gate::denies('district_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.districts.create');
    }

    public function store(StoreDistrictRequest $request)
    {
        $district = District::create($request->validated() + ['created_by' => auth()->id()]);

        return redirect()->route('admin.districts.index')->with('message', 'District created successfully.');
    }

    public function show(District $district)
    {
        abort_if(Gate::denies('district_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $district->load('region')->loadCount('counties');

        return view('admin.districts.show', compact('district'));
    }

    public function edit(District $district)
    {
        abort_if(Gate::denies('district_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.districts.edit', compact('district'));
    }

    public function update(UpdateDistrictRequest $request, District $district)
    {
        $district->update($request->validated() + ['updated_by' => auth()->id()]);

        return redirect()->route('admin.districts.index')->with('message', 'District updated successfully.');
    }

    public function destroy(District $district)
    {
        abort_if(Gate::denies('district_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($district->counties()->count() > 0) {
            return back()->with('error', 'Cannot delete district with existing counties.');
        }

        $district->delete();

        return redirect()->route('admin.districts.index')->with('message', 'District deleted successfully.');
    }

    public function massDestroy(Request $request)
    {
        abort_if(Gate::denies('district_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        District::whereIn('id', $request->input('ids'))->each(function ($district) {
            if ($district->counties()->count() === 0) {
                $district->delete();
            }
        });

        return response()->noContent();
    }
}
