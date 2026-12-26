@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.productionPlan.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.production-plans.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.productionPlan.fields.id') }}
                        </th>
                        <td>
                            {{ $productionPlan->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.productionPlan.fields.product_name') }}
                        </th>
                        <td>
                            {{ $productionPlan->product_name }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.productionPlan.fields.quantity_plan') }}
                        </th>
                        <td>
                            {{ $productionPlan->quantity_plan }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.productionPlan.fields.ff_total') }}
                        </th>
                        <td>
                            {{ $productionPlan->ff_total }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.productionPlan.fields.fp_total') }}
                        </th>
                        <td>
                            {{ $productionPlan->fp_total }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.productionPlan.fields.fpy_percentage') }}
                        </th>
                        <td>
                            {{ $productionPlan->fpy_percentage }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.productionPlan.fields.quantity_expected') }}
                        </th>
                        <td>
                            {{ $productionPlan->quantity_expected }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.failure.fields.machine') }}
                        </th>
                        <td>
                            {{ $productionPlan->machine->name ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.production-plans.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
