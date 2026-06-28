<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreParishRequest;
use App\Http\Requests\UpdateParishRequest;
use App\Models\Parish;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ParishController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('parish_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $parishes = Parish::with('subCounty.county.district.region')->withCount('villages')->latest()->paginate(20);

        return view('admin.parishes.index', compact('parishes'));
    }

    public function create()
    {
        abort_if(Gate::denies('parish_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.parishes.create');
    }

    public function store(StoreParishRequest $request)
    {
        $parish = Parish::create($request->validated() + ['created_by' => auth()->id()]);

        return redirect()->route('admin.parishes.index')->with('message', 'Parish created successfully.');
    }

    public function show(Parish $parish)
    {
        abort_if(Gate::denies('parish_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $parish->load('subCounty.county.district.region')->loadCount('villages');

        return view('admin.parishes.show', compact('parish'));
    }

    public function edit(Parish $parish)
    {
        abort_if(Gate::denies('parish_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.parishes.edit', compact('parish'));
    }

    public function update(UpdateParishRequest $request, Parish $parish)
    {
        $parish->update($request->validated() + ['updated_by' => auth()->id()]);

        return redirect()->route('admin.parishes.index')->with('message', 'Parish updated successfully.');
    }

    public function destroy(Parish $parish)
    {
        abort_if(Gate::denies('parish_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($parish->villages()->count() > 0) {
            return back()->with('error', 'Cannot delete parish with existing villages.');
        }

        $parish->delete();

        return redirect()->route('admin.parishes.index')->with('message', 'Parish deleted successfully.');
    }

    public function massDestroy(Request $request)
    {
        abort_if(Gate::denies('parish_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        Parish::whereIn('id', $request->input('ids'))->each(function ($parish) {
            if ($parish->villages()->count() === 0) {
                $parish->delete();
            }
        });

        return response()->noContent();
    }
}
