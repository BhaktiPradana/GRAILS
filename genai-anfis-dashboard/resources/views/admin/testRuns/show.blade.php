@extends('layouts.admin')
@section('content')

    <div class="card">
        <div class="card-header">
            {{ trans('global.show') }} {{ trans('cruds.testRun.title') }}
        </div>

        <div class="card-body">
            <div class="form-group">
                <div class="form-group">
                    <a class="btn btn-default" href="{{ route('admin.test-runs.index') }}">
                        {{ trans('global.back_to_list') }}
                    </a>
                </div>
                <table class="table table-bordered table-striped">
                    <tbody>
                    <tr>
                        <th style="width: 20%">
                            {{ trans('cruds.testRun.fields.id') }}
                        </th>
                        <td>
                            {{ $testRun->id }}
                        </td>
                        <th>
                            {{ trans('cruds.testRun.fields.test_run_code') }}
                        </th>
                        <td>
                            {{ $testRun->test_run_code }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.testRun.fields.test_run_type') }}
                        </th>
                        <td>
                            {{ $testRun->test_run_type }}
                        </td>
                        <th>
                            {{ trans('cruds.testRun.fields.process_class') }}
                        </th>
                        <td>
                            {{ $testRun->process_class }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.testRun.fields.date_time') }}
                        </th>
                        <td>
                            {{ $testRun->date_time }}
                        </td>
                        <th>
                            {{ trans('cruds.testRun.fields.result') }}
                        </th>
                        <td>
                            {{ App\Models\TestRun::RESULT_SELECT[$testRun->result] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.testRun.fields.test_plan') }}
                        </th>
                        <td>
                            {{ $testRun->test_plan->name ?? '' }}
                        </td>
                        <th>
                            {{ trans('cruds.testRun.fields.station') }}
                        </th>
                        <td>
                            {{ $testRun->station }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.testRun.fields.order') }}
                        </th>
                        <td>
                            {{ $testRun->order }}
                        </td>
                        <th>
                            {{ trans('cruds.testRun.fields.material') }}
                        </th>
                        <td>
                            {{ $testRun->material }}
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    {{ trans('cruds.testRunResult.title_singular') }}
                </div>

                <div class="card-body">
                    <table class=" table table-bordered table-striped table-hover">
                        <thead>
                        <tr>
                            <th style="width: 40%">Parameter Name</th>
                            <th style="width: 20%">Parameter Min</th>
                            <th style="width: 20%">Parameter Max</th>
                            <th style="width: 20%">Actual</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($testParameters as $params)
                            @php($testRunResultParameters = $testRunResult->where('test_parameters_id', $params->id)->first())
                            <tr>
                                <td>{{$params->name ?? ''}}</td>
                                <td>{{$params->min_value ?? ''}}</td>
                                <td>{{$params->max_value ?? ''}}</td>
                                <td>
                            <span
                                class="badge-{{ !$testRunResultParameters ? 'success' : ($testRunResultParameters->passed ? 'success' : 'danger')}}">
                                {{$testRunResultParameters->value ?? ''}}
                            </span>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                    <div class="form-group">
                        <a class="btn btn-default" href="{{ route('admin.test-runs.index') }}">
                            {{ trans('global.back_to_list') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    @parent
    <script>
        $(function () {
        });
    </script>
@endsection
