@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.datasetParameterValue.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.dataset-parameter-values.update", [$datasetParameterValue->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="dataset_parameter_id">{{ trans('cruds.datasetParameterValue.fields.dataset_parameter') }}</label>
                <select class="form-control select2 {{ $errors->has('dataset_parameter') ? 'is-invalid' : '' }}" name="dataset_parameter_id" id="dataset_parameter_id" required>
                    @foreach($dataset_parameters as $id => $entry)
                        <option value="{{ $id }}" {{ (old('dataset_parameter_id') ? old('dataset_parameter_id') : $datasetParameterValue->dataset_parameter->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('dataset_parameter'))
                    <div class="invalid-feedback">
                        {{ $errors->first('dataset_parameter') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.datasetParameterValue.fields.dataset_parameter_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="value">{{ trans('cruds.datasetParameterValue.fields.value') }}</label>
                <input class="form-control {{ $errors->has('value') ? 'is-invalid' : '' }}" type="text" name="value" id="value" value="{{ old('value', $datasetParameterValue->value) }}">
                @if($errors->has('value'))
                    <div class="invalid-feedback">
                        {{ $errors->first('value') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.datasetParameterValue.fields.value_helper') }}</span>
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