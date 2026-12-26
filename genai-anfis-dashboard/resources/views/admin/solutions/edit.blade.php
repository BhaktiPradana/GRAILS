@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.solution.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.solutions.update", [$solution->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="failure_id">{{ trans('cruds.solution.fields.failure') }}</label>
                <select class="form-control select2 {{ $errors->has('failure') ? 'is-invalid' : '' }}" name="failure_id" id="failure_id" required>
                    @foreach($failures as $id => $entry)
                        <option value="{{ $id }}" {{ (old('failure_id') ? old('failure_id') : $solution->failure->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('failure'))
                    <div class="invalid-feedback">
                        {{ $errors->first('failure') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.solution.fields.failure_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="reasoning">{{ trans('cruds.solution.fields.reasoning') }}</label>
                <input class="form-control {{ $errors->has('reasoning') ? 'is-invalid' : '' }}" type="text" name="reasoning" id="reasoning" value="{{ old('reasoning', $solution->reasoning) }}">
                @if($errors->has('reasoning'))
                    <div class="invalid-feedback">
                        {{ $errors->first('reasoning') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.solution.fields.reasoning_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="solution">{{ trans('cruds.solution.fields.solution') }}</label>
                <input class="form-control {{ $errors->has('solution') ? 'is-invalid' : '' }}" type="text" name="solution" id="solution" value="{{ old('solution', $solution->solution) }}" required>
                @if($errors->has('solution'))
                    <div class="invalid-feedback">
                        {{ $errors->first('solution') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.solution.fields.solution_helper') }}</span>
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