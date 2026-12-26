@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.datasetParameter.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.dataset-parameters.update", [$datasetParameter->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="name">{{ trans('cruds.datasetParameter.fields.name') }}</label>
                <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ old('name', $datasetParameter->name) }}" required>
                @if($errors->has('name'))
                    <div class="invalid-feedback">
                        {{ $errors->first('name') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.datasetParameter.fields.name_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.datasetParameter.fields.type') }}</label>
                <select class="form-control {{ $errors->has('type') ? 'is-invalid' : '' }}" name="type" id="type">
                    <option value disabled {{ old('type', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\DatasetParameter::TYPE_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('type', $datasetParameter->type) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('type'))
                    <div class="invalid-feedback">
                        {{ $errors->first('type') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.datasetParameter.fields.type_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="min_value">{{ trans('cruds.datasetParameter.fields.min_value') }}</label>
                <input class="form-control {{ $errors->has('min_value') ? 'is-invalid' : '' }}" type="text" name="min_value" id="min_value" value="{{ old('min_value', $datasetParameter->min_value) }}" required>
                @if($errors->has('min_value'))
                    <div class="invalid-feedback">
                        {{ $errors->first('min_value') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.datasetParameter.fields.min_value_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="max_value">{{ trans('cruds.datasetParameter.fields.max_value') }}</label>
                <input class="form-control {{ $errors->has('max_value') ? 'is-invalid' : '' }}" type="text" name="max_value" id="max_value" value="{{ old('max_value', $datasetParameter->max_value) }}">
                @if($errors->has('max_value'))
                    <div class="invalid-feedback">
                        {{ $errors->first('max_value') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.datasetParameter.fields.max_value_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="machine_id">{{ trans('cruds.datasetParameter.fields.machine') }}</label>
                <select class="form-control select2 {{ $errors->has('machine') ? 'is-invalid' : '' }}" name="machine_id" id="machine_id">
                    @foreach($machines as $id => $entry)
                        <option value="{{ $id }}" {{ (old('machine_id') ? old('machine_id') : $datasetParameter->machine->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('machine'))
                    <div class="invalid-feedback">
                        {{ $errors->first('machine') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.datasetParameter.fields.machine_helper') }}</span>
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