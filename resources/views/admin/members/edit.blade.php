@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.member.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.members.update", [$member->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="firstname">{{ trans('cruds.member.fields.firstname') }}</label>
                <input class="form-control {{ $errors->has('firstname') ? 'is-invalid' : '' }}" type="text" name="firstname" id="firstname" value="{{ old('firstname', $member->firstname) }}" required>
                @if($errors->has('firstname'))
                    <div class="invalid-feedback">
                        {{ $errors->first('firstname') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.member.fields.firstname_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="secondname">{{ trans('cruds.member.fields.secondname') }}</label>
                <input class="form-control {{ $errors->has('secondname') ? 'is-invalid' : '' }}" type="text" name="secondname" id="secondname" value="{{ old('secondname', $member->secondname) }}" required>
                @if($errors->has('secondname'))
                    <div class="invalid-feedback">
                        {{ $errors->first('secondname') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.member.fields.secondname_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="thirdname">{{ trans('cruds.member.fields.thirdname') }}</label>
                <input class="form-control {{ $errors->has('thirdname') ? 'is-invalid' : '' }}" type="text" name="thirdname" id="thirdname" value="{{ old('thirdname', $member->thirdname) }}">
                @if($errors->has('thirdname'))
                    <div class="invalid-feedback">
                        {{ $errors->first('thirdname') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.member.fields.thirdname_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="nin">{{ trans('cruds.member.fields.nin') }}</label>
                <input class="form-control {{ $errors->has('nin') ? 'is-invalid' : '' }}" type="text" name="nin" id="nin" value="{{ old('nin', $member->nin) }}" required>
                @if($errors->has('nin'))
                    <div class="invalid-feedback">
                        {{ $errors->first('nin') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.member.fields.nin_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="address">{{ trans('cruds.member.fields.address') }}</label>
                <input class="form-control {{ $errors->has('address') ? 'is-invalid' : '' }}" type="text" name="address" id="address" value="{{ old('address', $member->address) }}">
                @if($errors->has('address'))
                    <div class="invalid-feedback">
                        {{ $errors->first('address') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.member.fields.address_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="dob">{{ trans('cruds.member.fields.dob') }}</label>
                <input class="form-control date {{ $errors->has('dob') ? 'is-invalid' : '' }}" type="text" name="dob" id="dob" value="{{ old('dob', $member->dob) }}">
                @if($errors->has('dob'))
                    <div class="invalid-feedback">
                        {{ $errors->first('dob') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.member.fields.dob_helper') }}</span>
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