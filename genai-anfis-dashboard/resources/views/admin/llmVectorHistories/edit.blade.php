@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.llmVectorHistory.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.llm-vector-histories.update", [$llmVectorHistory->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="vector_data">{{ trans('cruds.llmVectorHistory.fields.vector_data') }}</label>
                <input class="form-control {{ $errors->has('vector_data') ? 'is-invalid' : '' }}" type="text" name="vector_data" id="vector_data" value="{{ old('vector_data', $llmVectorHistory->vector_data) }}" required>
                @if($errors->has('vector_data'))
                    <div class="invalid-feedback">
                        {{ $errors->first('vector_data') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.llmVectorHistory.fields.vector_data_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="request_type">{{ trans('cruds.llmVectorHistory.fields.request_type') }}</label>
                <input class="form-control {{ $errors->has('request_type') ? 'is-invalid' : '' }}" type="text" name="request_type" id="request_type" value="{{ old('request_type', $llmVectorHistory->request_type) }}">
                @if($errors->has('request_type'))
                    <div class="invalid-feedback">
                        {{ $errors->first('request_type') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.llmVectorHistory.fields.request_type_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="submitted_at">{{ trans('cruds.llmVectorHistory.fields.submitted_at') }}</label>
                <input class="form-control datetime {{ $errors->has('submitted_at') ? 'is-invalid' : '' }}" type="text" name="submitted_at" id="submitted_at" value="{{ old('submitted_at', $llmVectorHistory->submitted_at) }}" required>
                @if($errors->has('submitted_at'))
                    <div class="invalid-feedback">
                        {{ $errors->first('submitted_at') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.llmVectorHistory.fields.submitted_at_helper') }}</span>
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