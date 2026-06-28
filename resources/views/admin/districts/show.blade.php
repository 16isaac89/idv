@extends('layouts.admin')
@section('content')
<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.district.title') }}
    </div>
    <div class="card-body">
        <div class="form-group">
            <a class="btn btn-default" href="{{ route('admin.districts.index') }}">
                {{ trans('global.back_to_list') }}
            </a>
        </div>
        <table class="table table-bordered table-striped">
            <tbody>
                <tr>
                    <th>ID</th>
                    <td>{{ $district->id }}</td>
                </tr>
                <tr>
                    <th>Name</th>
                    <td>{{ $district->name }}</td>
                </tr>
                <tr>
                    <th>Code</th>
                    <td>{{ $district->code }}</td>
                </tr>
                <tr>
                    <th>Region</th>
                    <td>{{ $district->region->name ?? '' }}</td>
                </tr>
            </tbody>
        </table>
        <div class="form-group">
            <a class="btn btn-default" href="{{ route('admin.districts.index') }}">
                {{ trans('global.back_to_list') }}
            </a>
        </div>
    </div>
</div>
@endsection
