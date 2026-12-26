@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.testRunResult.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.test-run-results.update", [$testRunResult->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="test_run_id">{{ trans('cruds.testRunResult.fields.test_run') }}</label>
                <select class="form-control select2 {{ $errors->has('test_run') ? 'is-invalid' : '' }}" name="test_run_id" id="test_run_id" required>
                    @foreach($test_runs as $id => $entry)
                        <option value="{{ $id }}" {{ (old('test_run_id') ? old('test_run_id') : $testRunResult->test_run->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('test_run'))
                    <div class="invalid-feedback">
                        {{ $errors->first('test_run') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testRunResult.fields.test_run_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="test_parameters_id">{{ trans('cruds.testRunResult.fields.test_parameters') }}</label>
                <select class="form-control select2 {{ $errors->has('test_parameters') ? 'is-invalid' : '' }}" name="test_parameters_id" id="test_parameters_id">
                    @foreach($test_parameters as $id => $entry)
                        <option value="{{ $id }}" {{ (old('test_parameters_id') ? old('test_parameters_id') : $testRunResult->test_parameters->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('test_parameters'))
                    <div class="invalid-feedback">
                        {{ $errors->first('test_parameters') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testRunResult.fields.test_parameters_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="value">{{ trans('cruds.testRunResult.fields.value') }}</label>
                <input class="form-control {{ $errors->has('value') ? 'is-invalid' : '' }}" type="text" name="value" id="value" value="{{ old('value', $testRunResult->value) }}">
                @if($errors->has('value'))
                    <div class="invalid-feedback">
                        {{ $errors->first('value') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testRunResult.fields.value_helper') }}</span>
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