@extends('layouts.admin')
@section('content')
<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.district.title_singular') }}
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.districts.update', [$district->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="name">Name</label>
                <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ old('name', $district->name) }}" required>
                @if($errors->has('name'))
                    <div class="invalid-feedback">{{ $errors->first('name') }}</div>
                @endif
            </div>
            <div class="form-group">
                <label for="code">Code</label>
                <input class="form-control {{ $errors->has('code') ? 'is-invalid' : '' }}" type="text" name="code" id="code" value="{{ old('code', $district->code) }}">
                @if($errors->has('code'))
                    <div class="invalid-feedback">{{ $errors->first('code') }}</div>
                @endif
            </div>
            <div class="form-group">
                <label class="required" for="region_id">Region</label>
                <select class="form-control {{ $errors->has('region_id') ? 'is-invalid' : '' }}" name="region_id" id="region_id" required>
                    <option value disabled {{ old('region_id', null) === null ? 'selected' : '' }}>Select Region</option>
                    @foreach($regions as $id => $name)
                        <option value="{{ $id }}" {{ old('region_id', $district->region_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
                @if($errors->has('region_id'))
                    <div class="invalid-feedback">{{ $errors->first('region_id') }}</div>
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
