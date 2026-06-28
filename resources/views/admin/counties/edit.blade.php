@extends('layouts.admin')
@section('content')
<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.county.title_singular') }}
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.counties.update', [$county->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="name">Name</label>
                <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ old('name', $county->name) }}" required>
                @if($errors->has('name'))
                    <div class="invalid-feedback">{{ $errors->first('name') }}</div>
                @endif
            </div>
            <div class="form-group">
                <label for="code">Code</label>
                <input class="form-control {{ $errors->has('code') ? 'is-invalid' : '' }}" type="text" name="code" id="code" value="{{ old('code', $county->code) }}">
                @if($errors->has('code'))
                    <div class="invalid-feedback">{{ $errors->first('code') }}</div>
                @endif
            </div>
            <div class="form-group">
                <label class="required" for="district_id">District</label>
                <select class="form-control {{ $errors->has('district_id') ? 'is-invalid' : '' }}" name="district_id" id="district_id" required>
                    <option value disabled {{ old('district_id', null) === null ? 'selected' : '' }}>Select District</option>
                    @foreach($districts as $id => $name)
                        <option value="{{ $id }}" {{ old('district_id', $county->district_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
                @if($errors->has('district_id'))
                    <div class="invalid-feedback">{{ $errors->first('district_id') }}</div>
                @endif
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
