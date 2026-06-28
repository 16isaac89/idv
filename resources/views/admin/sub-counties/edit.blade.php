@extends('layouts.admin')
@section('content')
<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.sub_county.title_singular') }}
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.sub-counties.update', [$subCounty->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="name">Name</label>
                <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ old('name', $subCounty->name) }}" required>
                @if($errors->has('name'))
                    <div class="invalid-feedback">{{ $errors->first('name') }}</div>
                @endif
            </div>
            <div class="form-group">
                <label for="code">Code</label>
                <input class="form-control {{ $errors->has('code') ? 'is-invalid' : '' }}" type="text" name="code" id="code" value="{{ old('code', $subCounty->code) }}">
                @if($errors->has('code'))
                    <div class="invalid-feedback">{{ $errors->first('code') }}</div>
                @endif
            </div>
            <div class="form-group">
                <label class="required" for="county_id">County</label>
                <select class="form-control {{ $errors->has('county_id') ? 'is-invalid' : '' }}" name="county_id" id="county_id" required>
                    <option value disabled {{ old('county_id', null) === null ? 'selected' : '' }}>Select County</option>
                    @foreach($counties as $id => $name)
                        <option value="{{ $id }}" {{ old('county_id', $subCounty->county_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
                @if($errors->has('county_id'))
                    <div class="invalid-feedback">{{ $errors->first('county_id') }}</div>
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
