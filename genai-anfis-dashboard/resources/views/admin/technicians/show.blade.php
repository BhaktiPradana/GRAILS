@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.technician.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.technicians.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.technician.fields.id') }}
                        </th>
                        <td>
                            {{ $technician->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.technician.fields.name') }}
                        </th>
                        <td>
                            {{ $technician->name }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.technician.fields.user') }}
                        </th>
                        <td>
                            {{ $technician->user->name ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.technicians.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>

@endsection