@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.solution.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.solutions.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.solution.fields.id') }}
                        </th>
                        <td>
                            {{ $solution->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.solution.fields.failure') }}
                        </th>
                        <td>
                            {{ $solution->failure->code ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.solution.fields.reasoning') }}
                        </th>
                        <td>
                            {{ $solution->reasoning }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.solution.fields.solution') }}
                        </th>
                        <td>
                            {{ $solution->solution }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.solutions.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>

@endsection