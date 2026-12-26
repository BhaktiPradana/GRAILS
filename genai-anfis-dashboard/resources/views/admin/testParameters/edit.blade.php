@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.testParameter.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.test-parameters.update", [$testParameter->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="name">{{ trans('cruds.testParameter.fields.name') }}</label>
                <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ old('name', $testParameter->name) }}" required>
                @if($errors->has('name'))
                    <div class="invalid-feedback">
                        {{ $errors->first('name') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testParameter.fields.name_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required">{{ trans('cruds.testParameter.fields.type') }}</label>
                <select class="form-control {{ $errors->has('type') ? 'is-invalid' : '' }}" name="type" id="type" required>
                    <option value disabled {{ old('type', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\TestParameter::TYPE_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('type', $testParameter->type) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('type'))
                    <div class="invalid-feedback">
                        {{ $errors->first('type') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testParameter.fields.type_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="min_value">{{ trans('cruds.testParameter.fields.min_value') }}</label>
                <input class="form-control {{ $errors->has('min_value') ? 'is-invalid' : '' }}" type="text" name="min_value" id="min_value" value="{{ old('min_value', $testParameter->min_value) }}" required>
                @if($errors->has('min_value'))
                    <div class="invalid-feedback">
                        {{ $errors->first('min_value') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testParameter.fields.min_value_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="max_value">{{ trans('cruds.testParameter.fields.max_value') }}</label>
                <input class="form-control {{ $errors->has('max_value') ? 'is-invalid' : '' }}" type="text" name="max_value" id="max_value" value="{{ old('max_value', $testParameter->max_value) }}">
                @if($errors->has('max_value'))
                    <div class="invalid-feedback">
                        {{ $errors->first('max_value') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testParameter.fields.max_value_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="machine_id">{{ trans('cruds.testParameter.fields.machine') }}</label>
                <select class="form-control select2 {{ $errors->has('machine') ? 'is-invalid' : '' }}" name="machine_id" id="machine_id" required>
                    @foreach($machines as $id => $entry)
                        <option value="{{ $id }}" {{ (old('machine_id') ? old('machine_id') : $testParameter->machine->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('machine'))
                    <div class="invalid-feedback">
                        {{ $errors->first('machine') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testParameter.fields.machine_helper') }}</span>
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