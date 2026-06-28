@extends('layouts.admin')
@section('content')
<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.village.title_singular') }}
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.villages.update', [$village->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="name">Name</label>
                <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ old('name', $village->name) }}" required>
                @if($errors->has('name'))
                    <div class="invalid-feedback">{{ $errors->first('name') }}</div>
                @endif
            </div>
            <div class="form-group">
                <label for="code">Code</label>
                <input class="form-control {{ $errors->has('code') ? 'is-invalid' : '' }}" type="text" name="code" id="code" value="{{ old('code', $village->code) }}">
                @if($errors->has('code'))
                    <div class="invalid-feedback">{{ $errors->first('code') }}</div>
                @endif
            </div>
            <div class="form-group">
                <label class="required" for="parish_id">Parish</label>
                <select class="form-control {{ $errors->has('parish_id') ? 'is-invalid' : '' }}" name="parish_id" id="parish_id" required>
                    <option value disabled {{ old('parish_id', null) === null ? 'selected' : '' }}>Select Parish</option>
                    @foreach($parishes as $id => $name)
                        <option value="{{ $id }}" {{ old('parish_id', $village->parish_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
                @if($errors->has('parish_id'))
                    <div class="invalid-feedback">{{ $errors->first('parish_id') }}</div>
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
