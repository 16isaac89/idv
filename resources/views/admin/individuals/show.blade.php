@extends('layouts.admin')
@section('content')
<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.individual.title') }}
    </div>
    <div class="card-body">
        <div class="form-group">
            <a class="btn btn-default" href="{{ route('admin.individuals.index') }}">
                {{ trans('global.back_to_list') }}
            </a>
        </div>
        <table class="table table-bordered table-striped">
            <tbody>
                <tr>
                    <th>ID</th>
                    <td>{{ $individual->id }}</td>
                </tr>
                <tr>
                    <th>First Name</th>
                    <td>{{ $individual->first_name }}</td>
                </tr>
                <tr>
                    <th>Last Name</th>
                    <td>{{ $individual->last_name }}</td>
                </tr>
                <tr>
                    <th>Sex</th>
                    <td>{{ $individual->sex }}</td>
                </tr>
                <tr>
                    <th>Date of Birth</th>
                    <td>{{ $individual->date_of_birth ? date('d M Y', strtotime($individual->date_of_birth)) : '' }}</td>
                </tr>
                <tr>
                    <th>Age</th>
                    <td>{{ $individual->age }}</td>
                </tr>
                <tr>
                    <th>NIN</th>
                    <td>
                        @if($individual->nin)
                            <span class="badge badge-success">{{ $individual->nin }}</span>
                        @else
                            <span class="badge badge-danger">Not Available</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Household</th>
                    <td>{{ $individual->household->household_no ?? '' }} - {{ $individual->household->head_name ?? '' }}</td>
                </tr>
                <tr>
                    <th>Village</th>
                    <td>{{ $individual->household->village->name ?? '' }}</td>
                </tr>
                <tr>
                    <th>Voter Status</th>
                    <td>
                        @if($individual->voter_status == 'new')
                            <span class="badge badge-info">New Voter</span>
                        @elseif($individual->voter_status == 'old')
                            <span class="badge badge-primary">Old Voter</span>
                        @else
                            <span class="badge badge-secondary">{{ $individual->voter_status ?? 'N/A' }}</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Phone Number</th>
                    <td>{{ $individual->phone_number ?? '' }}</td>
                </tr>
                <tr>
                    <th>Education Level</th>
                    <td>{{ $individual->education_level ?? '' }}</td>
                </tr>
                <tr>
                    <th>Employment Status</th>
                    <td>{{ $individual->employment_status ?? '' }}</td>
                </tr>
                <tr>
                    <th>Sync Status</th>
                    <td>
                        @if($individual->sync_status == 'synced')
                            <span class="badge badge-success">Synced</span>
                        @elseif($individual->sync_status == 'pending')
                            <span class="badge badge-warning">Pending</span>
                        @else
                            <span class="badge badge-secondary">{{ $individual->sync_status ?? 'N/A' }}</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Flagged</th>
                    <td>
                        @if($individual->is_flagged)
                            <span class="badge badge-danger"><i class="fas fa-flag"></i> Flagged</span>
                        @else
                            <span class="badge badge-secondary">No</span>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
        <div class="form-group">
            <a class="btn btn-default" href="{{ route('admin.individuals.index') }}">
                {{ trans('global.back_to_list') }}
            </a>
        </div>
    </div>
</div>
@endsection
