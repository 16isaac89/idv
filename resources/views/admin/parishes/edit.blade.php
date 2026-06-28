@extends('layouts.admin')
@section('content')
<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.parish.title_singular') }}
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.parishes.update', [$parish->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="name">Name</label>
                <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ old('name', $parish->name) }}" required>
                @if($errors->has('name'))
                    <div class="invalid-feedback">{{ $errors->first('name') }}</div>
                @endif
            </div>
            <div class="form-group">
                <label for="code">Code</label>
                <input class="form-control {{ $errors->has('code') ? 'is-invalid' : '' }}" type="text" name="code" id="code" value="{{ old('code', $parish->code) }}">
                @if($errors->has('code'))
                    <div class="invalid-feedback">{{ $errors->first('code') }}</div>
                @endif
            </div>
            <div class="form-group">
                <label class="required" for="sub_county_id">Sub-County</label>
                <select class="form-control {{ $errors->has('sub_county_id') ? 'is-invalid' : '' }}" name="sub_county_id" id="sub_county_id" required>
                    <option value disabled {{ old('sub_county_id', null) === null ? 'selected' : '' }}>Select Sub-County</option>
                    @foreach($subCounties as $id => $name)
                        <option value="{{ $id }}" {{ old('sub_county_id', $parish->sub_county_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
                @if($errors->has('sub_county_id'))
                    <div class="invalid-feedback">{{ $errors->first('sub_county_id') }}</div>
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
