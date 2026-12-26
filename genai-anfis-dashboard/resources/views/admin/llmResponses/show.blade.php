@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.llmResponse.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.llm-responses.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.llmResponse.fields.id') }}
                        </th>
                        <td>
                            {{ $llmResponse->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.llmResponse.fields.responses') }}
                        </th>
                        <td>
                            {{ $llmResponse->responses }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.llmResponse.fields.additional_info') }}
                        </th>
                        <td>
                            {{ $llmResponse->additional_info }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.llmResponse.fields.failure') }}
                        </th>
                        <td>
                            {{ $llmResponse->failure->code ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.llm-responses.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>

@endsection