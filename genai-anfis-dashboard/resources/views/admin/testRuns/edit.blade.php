@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.testRun.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.test-runs.update", [$testRun->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="test_run_code">{{ trans('cruds.testRun.fields.test_run_code') }}</label>
                <input class="form-control {{ $errors->has('test_run_code') ? 'is-invalid' : '' }}" type="text" name="test_run_code" id="test_run_code" value="{{ old('test_run_code', $testRun->test_run_code) }}" required>
                @if($errors->has('test_run_code'))
                    <div class="invalid-feedback">
                        {{ $errors->first('test_run_code') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testRun.fields.test_run_code_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="test_run_type">{{ trans('cruds.testRun.fields.test_run_type') }}</label>
                <input class="form-control {{ $errors->has('test_run_type') ? 'is-invalid' : '' }}" type="text" name="test_run_type" id="test_run_type" value="{{ old('test_run_type', $testRun->test_run_type) }}">
                @if($errors->has('test_run_type'))
                    <div class="invalid-feedback">
                        {{ $errors->first('test_run_type') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testRun.fields.test_run_type_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="process_class">{{ trans('cruds.testRun.fields.process_class') }}</label>
                <input class="form-control {{ $errors->has('process_class') ? 'is-invalid' : '' }}" type="text" name="process_class" id="process_class" value="{{ old('process_class', $testRun->process_class) }}">
                @if($errors->has('process_class'))
                    <div class="invalid-feedback">
                        {{ $errors->first('process_class') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testRun.fields.process_class_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="date_time">{{ trans('cruds.testRun.fields.date_time') }}</label>
                <input class="form-control {{ $errors->has('date_time') ? 'is-invalid' : '' }}" type="text" name="date_time" id="date_time" value="{{ old('date_time', $testRun->date_time) }}">
                @if($errors->has('date_time'))
                    <div class="invalid-feedback">
                        {{ $errors->first('date_time') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testRun.fields.date_time_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.testRun.fields.result') }}</label>
                <select class="form-control {{ $errors->has('result') ? 'is-invalid' : '' }}" name="result" id="result">
                    <option value disabled {{ old('result', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\TestRun::RESULT_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('result', $testRun->result) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('result'))
                    <div class="invalid-feedback">
                        {{ $errors->first('result') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testRun.fields.result_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="test_plan_id">{{ trans('cruds.testRun.fields.test_plan') }}</label>
                <select class="form-control select2 {{ $errors->has('test_plan') ? 'is-invalid' : '' }}" name="test_plan_id" id="test_plan_id" required>
                    @foreach($test_plans as $id => $entry)
                        <option value="{{ $id }}" {{ (old('test_plan_id') ? old('test_plan_id') : $testRun->test_plan->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('test_plan'))
                    <div class="invalid-feedback">
                        {{ $errors->first('test_plan') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testRun.fields.test_plan_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="station">{{ trans('cruds.testRun.fields.station') }}</label>
                <input class="form-control {{ $errors->has('station') ? 'is-invalid' : '' }}" type="text" name="station" id="station" value="{{ old('station', $testRun->station) }}">
                @if($errors->has('station'))
                    <div class="invalid-feedback">
                        {{ $errors->first('station') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testRun.fields.station_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="order">{{ trans('cruds.testRun.fields.order') }}</label>
                <input class="form-control {{ $errors->has('order') ? 'is-invalid' : '' }}" type="text" name="order" id="order" value="{{ old('order', $testRun->order) }}">
                @if($errors->has('order'))
                    <div class="invalid-feedback">
                        {{ $errors->first('order') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testRun.fields.order_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="material">{{ trans('cruds.testRun.fields.material') }}</label>
                <input class="form-control {{ $errors->has('material') ? 'is-invalid' : '' }}" type="text" name="material" id="material" value="{{ old('material', $testRun->material) }}">
                @if($errors->has('material'))
                    <div class="invalid-feedback">
                        {{ $errors->first('material') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testRun.fields.material_helper') }}</span>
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