@extends('layouts.admin')
@section('content')
@php($query = request()->only(['region_id','district_id','status','voter_category','date_from','date_to']))
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>{{ $title }}</h1>
                <small class="text-muted">{{ number_format($total) }} record(s) in your scope</small>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> All reports
                </a>
            </div>
        </div>
    </div>
</div>
<div class="content">
    <div class="container-fluid">

        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-filter"></i> Filters</div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.reports.show', $type) }}" class="form-row align-items-end">
                    <div class="form-group col-md-3">
                        <label>Region</label>
                        <select name="region_id" class="form-control form-control-sm">
                            <option value="">All</option>
                            @foreach($regions as $r)
                                <option value="{{ $r->id }}" {{ ($filters['region_id'] ?? '') == $r->id ? 'selected' : '' }}>{{ $r->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-3">
                        <label>District</label>
                        <select name="district_id" class="form-control form-control-sm">
                            <option value="">All</option>
                            @foreach($districts as $d)
                                <option value="{{ $d->id }}" {{ ($filters['district_id'] ?? '') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Status</label>
                        <select name="status" class="form-control form-control-sm">
                            <option value="">All</option>
                            @foreach($statuses as $s)
                                <option value="{{ $s }}" {{ ($filters['status'] ?? '') == $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-2">
                        <label>From</label>
                        <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                    <div class="form-group col-md-2">
                        <label>To</label>
                        <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                    <div class="form-group col-md-12 mb-0">
                        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Apply</button>
                        <a href="{{ route('admin.reports.show', $type) }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Results</span>
                <div>
                    <a href="{{ route('admin.reports.export', $type) }}?{{ http_build_query(array_merge($query, ['format' => 'csv'])) }}" class="btn btn-sm btn-success"><i class="fas fa-file-csv"></i> CSV</a>
                    <a href="{{ route('admin.reports.export', $type) }}?{{ http_build_query(array_merge($query, ['format' => 'xlsx'])) }}" class="btn btn-sm btn-success"><i class="fas fa-file-excel"></i> Excel</a>
                    <a href="{{ route('admin.reports.print', $type) }}?{{ http_build_query($query) }}" target="_blank" class="btn btn-sm btn-danger"><i class="fas fa-file-pdf"></i> PDF / Print</a>
                </div>
            </div>
            <div class="card-body">
                @if($truncated)
                    <div class="alert alert-info py-2">
                        Showing the first {{ \App\Http\Controllers\Admin\ReportController::PREVIEW_LIMIT }} of {{ number_format($total) }} rows.
                        Export to CSV/Excel for the full dataset.
                    </div>
                @endif
                @if(count($rows) === 0)
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-inbox fa-2x mb-2"></i>
                        <p class="mb-0">No records match the selected filters.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover table-sm">
                            <thead class="thead-light">
                                <tr>@foreach($headings as $h)<th>{{ $h }}</th>@endforeach</tr>
                            </thead>
                            <tbody>
                                @foreach($rows as $row)
                                    <tr>@foreach($headings as $h)<td>{{ is_array($row[$h] ?? '') ? implode(', ', $row[$h]) : ($row[$h] ?? '') }}</td>@endforeach</tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
