@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.testParameter.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.test-parameters.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.testParameter.fields.id') }}
                        </th>
                        <td>
                            {{ $testParameter->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.testParameter.fields.name') }}
                        </th>
                        <td>
                            {{ $testParameter->name }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.testParameter.fields.type') }}
                        </th>
                        <td>
                            {{ App\Models\TestParameter::TYPE_SELECT[$testParameter->type] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.testParameter.fields.min_value') }}
                        </th>
                        <td>
                            {{ $testParameter->min_value }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.testParameter.fields.max_value') }}
                        </th>
                        <td>
                            {{ $testParameter->max_value }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.testParameter.fields.machine') }}
                        </th>
                        <td>
                            {{ $testParameter->machine->name ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.test-parameters.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>

@endsection