<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubCountyRequest;
use App\Http\Requests\UpdateSubCountyRequest;
use App\Models\SubCounty;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SubCountyController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('sub_county_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $subCounties = SubCounty::with('county.district.region')->withCount('parishes')->latest()->paginate(20);

        return view('admin.sub_counties.index', compact('subCounties'));
    }

    public function create()
    {
        abort_if(Gate::denies('sub_county_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.sub_counties.create');
    }

    public function store(StoreSubCountyRequest $request)
    {
        $subCounty = SubCounty::create($request->validated() + ['created_by' => auth()->id()]);

        return redirect()->route('admin.sub_counties.index')->with('message', 'Sub-county created successfully.');
    }

    public function show(SubCounty $subCounty)
    {
        abort_if(Gate::denies('sub_county_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $subCounty->load('county.district.region')->loadCount('parishes');

        return view('admin.sub_counties.show', compact('subCounty'));
    }

    public function edit(SubCounty $subCounty)
    {
        abort_if(Gate::denies('sub_county_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.sub_counties.edit', compact('subCounty'));
    }

    public function update(UpdateSubCountyRequest $request, SubCounty $subCounty)
    {
        $subCounty->update($request->validated() + ['updated_by' => auth()->id()]);

        return redirect()->route('admin.sub_counties.index')->with('message', 'Sub-county updated successfully.');
    }

    public function destroy(SubCounty $subCounty)
    {
        abort_if(Gate::denies('sub_county_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($subCounty->parishes()->count() > 0) {
            return back()->with('error', 'Cannot delete sub-county with existing parishes.');
        }

        $subCounty->delete();

        return redirect()->route('admin.sub_counties.index')->with('message', 'Sub-county deleted successfully.');
    }

    public function massDestroy(Request $request)
    {
        abort_if(Gate::denies('sub_county_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        SubCounty::whereIn('id', $request->input('ids'))->each(function ($subCounty) {
            if ($subCounty->parishes()->count() === 0) {
                $subCounty->delete();
            }
        });

        return response()->noContent();
    }
}
