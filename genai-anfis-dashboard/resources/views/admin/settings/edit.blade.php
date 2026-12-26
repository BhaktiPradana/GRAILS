@extends('layouts.admin')
@section('content')

    <div class="card">
        <div class="card-header">
            General {{ trans('cruds.setting.title_singular') }}
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route("admin.settings.update", [$setting->id]) }}"
                  enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="form-group">
                    <label for="llm_url_base">{{ trans('cruds.setting.fields.llm_url_base') }}</label>
                    <input class="form-control {{ $errors->has('llm_url_base') ? 'is-invalid' : '' }}" type="text"
                           name="llm_url_base" id="llm_url_base"
                           value="{{ old('llm_url_base', $setting->llm_url_base) }}">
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

    <div class="card">
        <div class="card-header">
            Import Data
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route("admin.settings.importData") }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="required" for="data_type">{{ trans('cruds.setting.fields.data_type') }}</label>
                    <select class="form-control select2 {{ $errors->has('data_type') ? 'is-invalid' : '' }}"
                            name="data_type" id="data_type" required>
                        <option value="solution" {{ old('data_type') == 'solution' ? 'selected' : '' }}>Solution
                        </option>
                        <option value="mes" {{ old('data_type') == 'mes' ? 'selected' : '' }}>MES</option>
                        <option value="datasets" {{ old('data_type') == 'datasets' ? 'selected' : '' }}>Datasets</option>
                    </select>
                    @if($errors->has('data_type'))
                        <div class="invalid-feedback">
                            {{ $errors->first('data_type') }}
                        </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.setting.fields.data_type_helper') }}</span>
                </div>
                <div class="form-group">
                    <label for="file">{{ trans('cruds.setting.fields.file') }}</label>
                    <input type="file" name="file" class="form-control" accept=".xls,.xlsx,.csv" required>
                    @if($errors->has('file'))
                        <div class="invalid-feedback">
                            {{ $errors->first('file') }}
                        </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.setting.fields.file_helper') }}</span>
                </div>
                <div class="form-group">
                    <button class="btn btn-primary" type="submit">
                        {{ trans('global.import') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection
