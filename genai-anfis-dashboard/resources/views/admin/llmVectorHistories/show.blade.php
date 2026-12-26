@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.llmVectorHistory.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.llm-vector-histories.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.llmVectorHistory.fields.id') }}
                        </th>
                        <td>
                            {{ $llmVectorHistory->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.llmVectorHistory.fields.vector_data') }}
                        </th>
                        <td>
                            {{ $llmVectorHistory->vector_data }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.llmVectorHistory.fields.request_type') }}
                        </th>
                        <td>
                            {{ $llmVectorHistory->request_type }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.llmVectorHistory.fields.submitted_at') }}
                        </th>
                        <td>
                            {{ $llmVectorHistory->submitted_at }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.llm-vector-histories.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>

@endsection