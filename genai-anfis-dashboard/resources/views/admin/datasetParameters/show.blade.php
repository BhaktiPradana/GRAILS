@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.datasetParameter.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.dataset-parameters.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.datasetParameter.fields.id') }}
                        </th>
                        <td>
                            {{ $datasetParameter->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.datasetParameter.fields.name') }}
                        </th>
                        <td>
                            {{ $datasetParameter->name }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.datasetParameter.fields.type') }}
                        </th>
                        <td>
                            {{ App\Models\DatasetParameter::TYPE_SELECT[$datasetParameter->type] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.datasetParameter.fields.min_value') }}
                        </th>
                        <td>
                            {{ $datasetParameter->min_value }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.datasetParameter.fields.max_value') }}
                        </th>
                        <td>
                            {{ $datasetParameter->max_value }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.datasetParameter.fields.machine') }}
                        </th>
                        <td>
                            {{ $datasetParameter->machine->name ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.dataset-parameters.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>

@endsection