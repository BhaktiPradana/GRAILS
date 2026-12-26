@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.llmResponse.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.llm-responses.update", [$llmResponse->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="responses">{{ trans('cruds.llmResponse.fields.responses') }}</label>
                <input class="form-control {{ $errors->has('responses') ? 'is-invalid' : '' }}" type="text" name="responses" id="responses" value="{{ old('responses', $llmResponse->responses) }}" required>
                @if($errors->has('responses'))
                    <div class="invalid-feedback">
                        {{ $errors->first('responses') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.llmResponse.fields.responses_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="additional_info">{{ trans('cruds.llmResponse.fields.additional_info') }}</label>
                <textarea class="form-control {{ $errors->has('additional_info') ? 'is-invalid' : '' }}" name="additional_info" id="additional_info">{{ old('additional_info', $llmResponse->additional_info) }}</textarea>
                @if($errors->has('additional_info'))
                    <div class="invalid-feedback">
                        {{ $errors->first('additional_info') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.llmResponse.fields.additional_info_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="failure_id">{{ trans('cruds.llmResponse.fields.failure') }}</label>
                <select class="form-control select2 {{ $errors->has('failure') ? 'is-invalid' : '' }}" name="failure_id" id="failure_id" required>
                    @foreach($failures as $id => $entry)
                        <option value="{{ $id }}" {{ (old('failure_id') ? old('failure_id') : $llmResponse->failure->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('failure'))
                    <div class="invalid-feedback">
                        {{ $errors->first('failure') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.llmResponse.fields.failure_helper') }}</span>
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