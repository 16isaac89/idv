@extends('layouts.admin')
@section('content')
<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.parish.title') }}
    </div>
    <div class="card-body">
        <div class="form-group">
            <a class="btn btn-default" href="{{ route('admin.parishes.index') }}">
                {{ trans('global.back_to_list') }}
            </a>
        </div>
        <table class="table table-bordered table-striped">
            <tbody>
                <tr>
                    <th>ID</th>
                    <td>{{ $parish->id }}</td>
                </tr>
                <tr>
                    <th>Name</th>
                    <td>{{ $parish->name }}</td>
                </tr>
                <tr>
                    <th>Code</th>
                    <td>{{ $parish->code }}</td>
                </tr>
                <tr>
                    <th>Sub-County</th>
                    <td>{{ $parish->subCounty->name ?? '' }}</td>
                </tr>
            </tbody>
        </table>
        <div class="form-group">
            <a class="btn btn-default" href="{{ route('admin.parishes.index') }}">
                {{ trans('global.back_to_list') }}
            </a>
        </div>
    </div>
</div>
@endsection
