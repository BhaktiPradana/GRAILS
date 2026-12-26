@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.create') }} {{ trans('cruds.setting.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.settings.store") }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="llm_url_base">{{ trans('cruds.setting.fields.llm_url_base') }}</label>
                <input class="form-control {{ $errors->has('llm_url_base') ? 'is-invalid' : '' }}" type="text" name="llm_url_base" id="llm_url_base" value="{{ old('llm_url_base', '') }}">
                @if($errors->has('llm_url_base'))
                    <div class="invalid-feedback">
                        {{ $errors->first('llm_url_base') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.setting.fields.llm_url_base_helper') }}</span>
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