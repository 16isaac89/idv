@extends('layouts.admin')
@section('content')
<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.village.title') }}
    </div>
    <div class="card-body">
        <div class="form-group">
            <a class="btn btn-default" href="{{ route('admin.villages.index') }}">
                {{ trans('global.back_to_list') }}
            </a>
        </div>
        <table class="table table-bordered table-striped">
            <tbody>
                <tr>
                    <th>ID</th>
                    <td>{{ $village->id }}</td>
                </tr>
                <tr>
                    <th>Name</th>
                    <td>{{ $village->name }}</td>
                </tr>
                <tr>
                    <th>Code</th>
                    <td>{{ $village->code }}</td>
                </tr>
                <tr>
                    <th>Parish</th>
                    <td>{{ $village->parish->name ?? '' }}</td>
                </tr>
            </tbody>
        </table>
        <div class="form-group">
            <a class="btn btn-default" href="{{ route('admin.villages.index') }}">
                {{ trans('global.back_to_list') }}
            </a>
        </div>
    </div>
</div>
@endsection
