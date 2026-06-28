@extends('layouts.admin')
@section('content')
<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.household.title_singular') }}
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.households.update', [$household->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="household_no">Household Number</label>
                <input class="form-control {{ $errors->has('household_no') ? 'is-invalid' : '' }}" type="text" name="household_no" id="household_no" value="{{ old('household_no', $household->household_no) }}">
                @if($errors->has('household_no'))
                    <div class="invalid-feedback">{{ $errors->first('household_no') }}</div>
                @endif
            </div>
            <div class="form-group">
                <label class="required" for="head_name">Head of Household Name</label>
                <input class="form-control {{ $errors->has('head_name') ? 'is-invalid' : '' }}" type="text" name="head_name" id="head_name" value="{{ old('head_name', $household->head_name) }}" required>
                @if($errors->has('head_name'))
                    <div class="invalid-feedback">{{ $errors->first('head_name') }}</div>
                @endif
            </div>
            <div class="form-group">
                <label class="required" for="village_id">Village</label>
                <select class="form-control {{ $errors->has('village_id') ? 'is-invalid' : '' }}" name="village_id" id="village_id" required>
                    <option value disabled {{ old('village_id', null) === null ? 'selected' : '' }}>Select Village</option>
                    @foreach($villages as $id => $name)
                        <option value="{{ $id }}" {{ old('village_id', $household->village_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
                @if($errors->has('village_id'))
                    <div class="invalid-feedback">{{ $errors->first('village_id') }}</div>
                @endif
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}" name="status" id="status">
                    <option value disabled {{ old('status', null) === null ? 'selected' : '' }}>Select Status</option>
                    <option value="active" {{ old('status', $household->status) == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $household->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @if($errors->has('status'))
                    <div class="invalid-feedback">{{ $errors->first('status') }}</div>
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
