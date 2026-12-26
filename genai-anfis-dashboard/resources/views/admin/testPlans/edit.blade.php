@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.testPlan.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.test-plans.update", [$testPlan->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="name">{{ trans('cruds.testPlan.fields.name') }}</label>
                <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ old('name', $testPlan->name) }}" required>
                @if($errors->has('name'))
                    <div class="invalid-feedback">
                        {{ $errors->first('name') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testPlan.fields.name_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="group">{{ trans('cruds.testPlan.fields.group') }}</label>
                <input class="form-control {{ $errors->has('group') ? 'is-invalid' : '' }}" type="text" name="group" id="group" value="{{ old('group', $testPlan->group) }}">
                @if($errors->has('group'))
                    <div class="invalid-feedback">
                        {{ $errors->first('group') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testPlan.fields.group_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="version">{{ trans('cruds.testPlan.fields.version') }}</label>
                <input class="form-control {{ $errors->has('version') ? 'is-invalid' : '' }}" type="text" name="version" id="version" value="{{ old('version', $testPlan->version) }}">
                @if($errors->has('version'))
                    <div class="invalid-feedback">
                        {{ $errors->first('version') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testPlan.fields.version_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="production_plan_id">{{ trans('cruds.testPlan.fields.production_plan') }}</label>
                <select class="form-control select2 {{ $errors->has('production_plan') ? 'is-invalid' : '' }}" name="production_plan_id" id="production_plan_id" required>
                    @foreach($production_plans as $id => $entry)
                        <option value="{{ $id }}" {{ (old('production_plan_id') ? old('production_plan_id') : $testPlan->production_plan->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('production_plan'))
                    <div class="invalid-feedback">
                        {{ $errors->first('production_plan') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testPlan.fields.production_plan_helper') }}</span>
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