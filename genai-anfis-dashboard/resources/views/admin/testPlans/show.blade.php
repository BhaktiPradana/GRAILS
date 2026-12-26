@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.testPlan.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.test-plans.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.testPlan.fields.id') }}
                        </th>
                        <td>
                            {{ $testPlan->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.testPlan.fields.name') }}
                        </th>
                        <td>
                            {{ $testPlan->name }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.testPlan.fields.group') }}
                        </th>
                        <td>
                            {{ $testPlan->group }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.testPlan.fields.version') }}
                        </th>
                        <td>
                            {{ $testPlan->version }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.testPlan.fields.production_plan') }}
                        </th>
                        <td>
                            {{ $testPlan->production_plan->product_name ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.test-plans.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>

@endsection