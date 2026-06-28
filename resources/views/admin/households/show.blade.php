@extends('layouts.admin')
@section('content')
<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.household.title') }}
    </div>
    <div class="card-body">
        <div class="form-group">
            <a class="btn btn-default" href="{{ route('admin.households.index') }}">
                {{ trans('global.back_to_list') }}
            </a>
        </div>
        <table class="table table-bordered table-striped">
            <tbody>
                <tr>
                    <th>ID</th>
                    <td>{{ $household->id }}</td>
                </tr>
                <tr>
                    <th>Household Number</th>
                    <td>{{ $household->household_no }}</td>
                </tr>
                <tr>
                    <th>Head of Household</th>
                    <td>{{ $household->head_name }}</td>
                </tr>
                <tr>
                    <th>Village</th>
                    <td>{{ $household->village->name ?? '' }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if($household->status == 'active')
                            <span class="badge badge-success">Active</span>
                        @elseif($household->status == 'inactive')
                            <span class="badge badge-danger">Inactive</span>
                        @else
                            <span class="badge badge-secondary">{{ $household->status ?? 'N/A' }}</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Sync Status</th>
                    <td>
                        @if($household->sync_status == 'synced')
                            <span class="badge badge-success">Synced</span>
                        @elseif($household->sync_status == 'pending')
                            <span class="badge badge-warning">Pending</span>
                        @else
                            <span class="badge badge-secondary">{{ $household->sync_status ?? 'N/A' }}</span>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
        <div class="form-group">
            <a class="btn btn-default" href="{{ route('admin.households.index') }}">
                {{ trans('global.back_to_list') }}
            </a>
        </div>
    </div>
</div>
@endsection
