<?php

namespace App\Http\Controllers\Admin;

use App\Models\Individual;
use App\Models\Household;
use App\Http\Requests\StoreIndividualRequest;
use App\Http\Requests\UpdateIndividualRequest;
use Illuminate\Http\Request;
use Gate;
use Symfony\Component\HttpFoundation\Response;

class IndividualController
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('individual_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $query = Individual::with(['household', 'createdBy']);

        if ($request->filled('household_id')) {
            $query->where('household_id', $request->household_id);
        }
        if ($request->filled('sex')) {
            $query->where('sex', $request->sex);
        }
        if ($request->filled('age_group')) {
            $query->where('age_group', $request->age_group);
        }
        if ($request->filled('voter_status')) {
            $query->where('voter_status', $request->boolean('voter_status'));
        }
        if ($request->filled('has_nin')) {
            $query->where('has_nin', $request->boolean('has_nin'));
        }
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('nin_hash', 'like', "%{$search}%");
            });
        }

        $individuals = $query->latest()->paginate(20);

        return view('admin.individuals.index', compact('individuals'));
    }

    public function create()
    {
        abort_if(Gate::denies('individual_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $households = Household::where('status', '!=', 'archived')
            ->orderBy('household_code')
            ->get();

        return view('admin.individuals.create', compact('households'));
    }

    public function store(StoreIndividualRequest $request)
    {
        $individual = Individual::create($request->validated() + [
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('admin.individuals.show', $individual)
            ->with('message', 'Individual created successfully.');
    }

    public function show(Individual $individual)
    {
        abort_if(Gate::denies('individual_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $individual->load(['household.region', 'household.district', 'household.village', 'createdBy']);

        return view('admin.individuals.show', compact('individual'));
    }

    public function edit(Individual $individual)
    {
        abort_if(Gate::denies('individual_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $households = Household::where('status', '!=', 'archived')
            ->orderBy('household_code')
            ->get();

        return view('admin.individuals.edit', compact('individual', 'households'));
    }

    public function update(UpdateIndividualRequest $request, Individual $individual)
    {
        $individual->update($request->validated() + ['updated_by' => auth()->id()]);

        return redirect()->route('admin.individuals.show', $individual)
            ->with('message', 'Individual updated successfully.');
    }

    public function destroy(Individual $individual)
    {
        abort_if(Gate::denies('individual_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $individual->delete();

        return redirect()->route('admin.individuals.index')
            ->with('message', 'Individual deleted successfully.');
    }

    public function massDestroy(Request $request)
    {
        abort_if(Gate::denies('individual_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        Individual::whereIn('id', $request->input('ids'))->each(function ($individual) {
            $individual->delete();
        });

        return response()->noContent();
    }
}
