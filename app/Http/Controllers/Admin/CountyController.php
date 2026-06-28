<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCountyRequest;
use App\Http\Requests\UpdateCountyRequest;
use App\Models\County;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CountyController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('county_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $counties = County::with('district.region')->withCount('subCounties')->latest()->paginate(20);

        return view('admin.counties.index', compact('counties'));
    }

    public function create()
    {
        abort_if(Gate::denies('county_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.counties.create');
    }

    public function store(StoreCountyRequest $request)
    {
        $county = County::create($request->validated() + ['created_by' => auth()->id()]);

        return redirect()->route('admin.counties.index')->with('message', 'County created successfully.');
    }

    public function show(County $county)
    {
        abort_if(Gate::denies('county_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $county->load('district.region')->loadCount('subCounties');

        return view('admin.counties.show', compact('county'));
    }

    public function edit(County $county)
    {
        abort_if(Gate::denies('county_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.counties.edit', compact('county'));
    }

    public function update(UpdateCountyRequest $request, County $county)
    {
        $county->update($request->validated() + ['updated_by' => auth()->id()]);

        return redirect()->route('admin.counties.index')->with('message', 'County updated successfully.');
    }

    public function destroy(County $county)
    {
        abort_if(Gate::denies('county_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($county->subCounties()->count() > 0) {
            return back()->with('error', 'Cannot delete county with existing sub-counties.');
        }

        $county->delete();

        return redirect()->route('admin.counties.index')->with('message', 'County deleted successfully.');
    }

    public function massDestroy(Request $request)
    {
        abort_if(Gate::denies('county_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        County::whereIn('id', $request->input('ids'))->each(function ($county) {
            if ($county->subCounties()->count() === 0) {
                $county->delete();
            }
        });

        return response()->noContent();
    }
}
