@extends('layouts.admin')
@section('content')
<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.sub_county.title') }}
    </div>
    <div class="card-body">
        <div class="form-group">
            <a class="btn btn-default" href="{{ route('admin.sub-counties.index') }}">
                {{ trans('global.back_to_list') }}
            </a>
        </div>
        <table class="table table-bordered table-striped">
            <tbody>
                <tr>
                    <th>ID</th>
                    <td>{{ $subCounty->id }}</td>
                </tr>
                <tr>
                    <th>Name</th>
                    <td>{{ $subCounty->name }}</td>
                </tr>
                <tr>
                    <th>Code</th>
                    <td>{{ $subCounty->code }}</td>
                </tr>
                <tr>
                    <th>County</th>
                    <td>{{ $subCounty->county->name ?? '' }}</td>
                </tr>
            </tbody>
        </table>
        <div class="form-group">
            <a class="btn btn-default" href="{{ route('admin.sub-counties.index') }}">
                {{ trans('global.back_to_list') }}
            </a>
        </div>
    </div>
</div>
@endsection
