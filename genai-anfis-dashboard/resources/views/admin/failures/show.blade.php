@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.failure.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.failures.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.failure.fields.id') }}
                        </th>
                        <td>
                            {{ $failure->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.failure.fields.code') }}
                        </th>
                        <td>
                            {{ $failure->code }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.failure.fields.machine') }}
                        </th>
                        <td>
                            {{ $failure->machine->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.failure.fields.failure_type') }}
                        </th>
                        <td>
                            {{ $failure->failure_type }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.failure.fields.failure_description') }}
                        </th>
                        <td>
                            {{ $failure->failure_description }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.failure.fields.technician') }}
                        </th>
                        <td>
                            {{ $failure->technician->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.failure.fields.test_parameter') }}
                        </th>
                        <td>
                            {{ $failure->test_parameter->name ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.failures.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>

@endsection