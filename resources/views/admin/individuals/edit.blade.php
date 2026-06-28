@extends('layouts.admin')
@section('content')
<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.individual.title_singular') }}
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.individuals.update', [$individual->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="required" for="first_name">First Name</label>
                        <input class="form-control {{ $errors->has('first_name') ? 'is-invalid' : '' }}" type="text" name="first_name" id="first_name" value="{{ old('first_name', $individual->first_name) }}" required>
                        @if($errors->has('first_name'))
                            <div class="invalid-feedback">{{ $errors->first('first_name') }}</div>
                        @endif
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="required" for="last_name">Last Name</label>
                        <input class="form-control {{ $errors->has('last_name') ? 'is-invalid' : '' }}" type="text" name="last_name" id="last_name" value="{{ old('last_name', $individual->last_name) }}" required>
                        @if($errors->has('last_name'))
                            <div class="invalid-feedback">{{ $errors->first('last_name') }}</div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="required" for="sex">Sex</label>
                        <select class="form-control {{ $errors->has('sex') ? 'is-invalid' : '' }}" name="sex" id="sex" required>
                            <option value disabled {{ old('sex', null) === null ? 'selected' : '' }}>Select Sex</option>
                            <option value="Male" {{ old('sex', $individual->sex) == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('sex', $individual->sex) == 'Female' ? 'selected' : '' }}>Female</option>
                        </select>
                        @if($errors->has('sex'))
                            <div class="invalid-feedback">{{ $errors->first('sex') }}</div>
                        @endif
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="date_of_birth">Date of Birth</label>
                        <input class="form-control {{ $errors->has('date_of_birth') ? 'is-invalid' : '' }}" type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth', $individual->date_of_birth ? date('Y-m-d', strtotime($individual->date_of_birth)) : '') }}">
                        @if($errors->has('date_of_birth'))
                            <div class="invalid-feedback">{{ $errors->first('date_of_birth') }}</div>
                        @endif
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="nin">NIN (National ID Number)</label>
                        <input class="form-control {{ $errors->has('nin') ? 'is-invalid' : '' }}" type="text" name="nin" id="nin" value="{{ old('nin', $individual->nin) }}">
                        @if($errors->has('nin'))
                            <div class="invalid-feedback">{{ $errors->first('nin') }}</div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="required" for="household_id">Household</label>
                        <select class="form-control {{ $errors->has('household_id') ? 'is-invalid' : '' }}" name="household_id" id="household_id" required>
                            <option value disabled {{ old('household_id', null) === null ? 'selected' : '' }}>Select Household</option>
                            @foreach($households as $id => $name)
                                <option value="{{ $id }}" {{ old('household_id', $individual->household_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                        @if($errors->has('household_id'))
                            <div class="invalid-feedback">{{ $errors->first('household_id') }}</div>
                        @endif
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="voter_status">Voter Status</label>
                        <select class="form-control {{ $errors->has('voter_status') ? 'is-invalid' : '' }}" name="voter_status" id="voter_status">
                            <option value disabled {{ old('voter_status', null) === null ? 'selected' : '' }}>Select Status</option>
                            <option value="new" {{ old('voter_status', $individual->voter_status) == 'new' ? 'selected' : '' }}>New Voter</option>
                            <option value="old" {{ old('voter_status', $individual->voter_status) == 'old' ? 'selected' : '' }}>Old Voter</option>
                        </select>
                        @if($errors->has('voter_status'))
                            <div class="invalid-feedback">{{ $errors->first('voter_status') }}</div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="phone_number">Phone Number</label>
                        <input class="form-control {{ $errors->has('phone_number') ? 'is-invalid' : '' }}" type="text" name="phone_number" id="phone_number" value="{{ old('phone_number', $individual->phone_number) }}">
                        @if($errors->has('phone_number'))
                            <div class="invalid-feedback">{{ $errors->first('phone_number') }}</div>
                        @endif
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="education_level">Education Level</label>
                        <select class="form-control {{ $errors->has('education_level') ? 'is-invalid' : '' }}" name="education_level" id="education_level">
                            <option value disabled {{ old('education_level', null) === null ? 'selected' : '' }}>Select Level</option>
                            <option value="None" {{ old('education_level', $individual->education_level) == 'None' ? 'selected' : '' }}>None</option>
                            <option value="Primary" {{ old('education_level', $individual->education_level) == 'Primary' ? 'selected' : '' }}>Primary</option>
                            <option value="Secondary" {{ old('education_level', $individual->education_level) == 'Secondary' ? 'selected' : '' }}>Secondary</option>
                            <option value="Tertiary" {{ old('education_level', $individual->education_level) == 'Tertiary' ? 'selected' : '' }}>Tertiary</option>
                            <option value="University" {{ old('education_level', $individual->education_level) == 'University' ? 'selected' : '' }}>University</option>
                        </select>
                        @if($errors->has('education_level'))
                            <div class="invalid-feedback">{{ $errors->first('education_level') }}</div>
                        @endif
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="employment_status">Employment Status</label>
                        <select class="form-control {{ $errors->has('employment_status') ? 'is-invalid' : '' }}" name="employment_status" id="employment_status">
                            <option value disabled {{ old('employment_status', null) === null ? 'selected' : '' }}>Select Status</option>
                            <option value="Employed" {{ old('employment_status', $individual->employment_status) == 'Employed' ? 'selected' : '' }}>Employed</option>
                            <option value="Unemployed" {{ old('employment_status', $individual->employment_status) == 'Unemployed' ? 'selected' : '' }}>Unemployed</option>
                            <option value="Self-Employed" {{ old('employment_status', $individual->employment_status) == 'Self-Employed' ? 'selected' : '' }}>Self-Employed</option>
                            <option value="Student" {{ old('employment_status', $individual->employment_status) == 'Student' ? 'selected' : '' }}>Student</option>
                            <option value="Retired" {{ old('employment_status', $individual->employment_status) == 'Retired' ? 'selected' : '' }}>Retired</option>
                        </select>
                        @if($errors->has('employment_status'))
                            <div class="invalid-feedback">{{ $errors->first('employment_status') }}</div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="form-group">
                <button class="btn btn-danger" type="submit">
                    {{ trans('global.save') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
