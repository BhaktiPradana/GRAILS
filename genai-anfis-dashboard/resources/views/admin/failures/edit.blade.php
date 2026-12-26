@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.failure.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.failures.update", [$failure->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="code">{{ trans('cruds.failure.fields.code') }}</label>
                <input class="form-control {{ $errors->has('code') ? 'is-invalid' : '' }}" type="text" name="code" id="code" value="{{ old('code', $failure->code) }}" required>
                @if($errors->has('code'))
                    <div class="invalid-feedback">
                        {{ $errors->first('code') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.failure.fields.code_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="machine_id">{{ trans('cruds.failure.fields.machine') }}</label>
                <select class="form-control select2 {{ $errors->has('machine') ? 'is-invalid' : '' }}" name="machine_id" id="machine_id" required>
                    @foreach($machines as $id => $entry)
                        <option value="{{ $id }}" {{ (old('machine_id') ? old('machine_id') : $failure->machine->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('machine'))
                    <div class="invalid-feedback">
                        {{ $errors->first('machine') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.failure.fields.machine_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="failure_type">{{ trans('cruds.failure.fields.failure_type') }}</label>
                <input class="form-control {{ $errors->has('failure_type') ? 'is-invalid' : '' }}" type="text" name="failure_type" id="failure_type" value="{{ old('failure_type', $failure->failure_type) }}">
                @if($errors->has('failure_type'))
                    <div class="invalid-feedback">
                        {{ $errors->first('failure_type') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.failure.fields.failure_type_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="failure_description">{{ trans('cruds.failure.fields.failure_description') }}</label>
                <textarea class="form-control {{ $errors->has('failure_description') ? 'is-invalid' : '' }}" name="failure_description" id="failure_description">{{ old('failure_description', $failure->failure_description) }}</textarea>
                @if($errors->has('failure_description'))
                    <div class="invalid-feedback">
                        {{ $errors->first('failure_description') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.failure.fields.failure_description_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="technician_id">{{ trans('cruds.failure.fields.technician') }}</label>
                <select class="form-control select2 {{ $errors->has('technician') ? 'is-invalid' : '' }}" name="technician_id" id="technician_id">
                    @foreach($technicians as $id => $entry)
                        <option value="{{ $id }}" {{ (old('technician_id') ? old('technician_id') : $failure->technician->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('technician'))
                    <div class="invalid-feedback">
                        {{ $errors->first('technician') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.failure.fields.technician_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="test_parameter_id">{{ trans('cruds.failure.fields.test_parameter') }}</label>
                <select class="form-control select2 {{ $errors->has('test_parameter') ? 'is-invalid' : '' }}" name="test_parameter_id" id="test_parameter_id">
                    @foreach($test_parameters as $id => $entry)
                        <option value="{{ $id }}" {{ (old('test_parameter_id') ? old('test_parameter_id') : $failure->test_parameter->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('test_parameter'))
                    <div class="invalid-feedback">
                        {{ $errors->first('test_parameter') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.failure.fields.test_parameter_helper') }}</span>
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