@extends('layouts.admin')
@section('content')
<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.county.title') }}
    </div>
    <div class="card-body">
        <div class="form-group">
            <a class="btn btn-default" href="{{ route('admin.counties.index') }}">
                {{ trans('global.back_to_list') }}
            </a>
        </div>
        <table class="table table-bordered table-striped">
            <tbody>
                <tr>
                    <th>ID</th>
                    <td>{{ $county->id }}</td>
                </tr>
                <tr>
                    <th>Name</th>
                    <td>{{ $county->name }}</td>
                </tr>
                <tr>
                    <th>Code</th>
                    <td>{{ $county->code }}</td>
                </tr>
                <tr>
                    <th>District</th>
                    <td>{{ $county->district->name ?? '' }}</td>
                </tr>
            </tbody>
        </table>
        <div class="form-group">
            <a class="btn btn-default" href="{{ route('admin.counties.index') }}">
                {{ trans('global.back_to_list') }}
            </a>
        </div>
    </div>
</div>
@endsection
