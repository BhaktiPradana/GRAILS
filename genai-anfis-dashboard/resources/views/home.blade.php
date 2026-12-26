@extends('layouts.admin')
@section('content')
    <div class="content">

        <div class="row">
            <div class="col-md-3">
                <div class="card" style="height: 400px; overflow-y: auto;">
                    <div class="card-header">
                        <b>Daily</b>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-bordered table-striped table-hover">
                                    <thead>
                                    <tr>
                                        <th style="width: 30%">Product</th>
                                        <th colspan="2" style="width: 70%">Product Name</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @php
                                        $productionPlanSum = $productionPlan->sum('quantity_plan') != 0 ? $productionPlan->sum('quantity_plan') : 1;
                                    @endphp
                                    <tr>
                                        <td>Plan</td>
                                        <td>{{ $productionPlan->sum('quantity_plan') ?? 0}}</td>
                                        <td>-</td>
                                    </tr>
                                    <tr>
                                        <td>Actual</td>
                                        <td>{{ $testRuns->count() ?? 0 }}</td>
                                        <td>{{ round(($testRuns->count() * 100) / ($productionPlanSum), 2)}}
                                            %
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>FF</td>
                                        <td>{{ $testRuns->where('passed', false)->count() ?? 0 }}</td>
                                        @if($testRuns->count() > 0)
                                            <td>
                                                {{ round(($testRuns->where('passed', false)->count() * 100) / ($testRuns->where('passed', false)->count() + $testRuns->where('passed', true)->count()), 2) }}
                                                %
                                            </td>
                                        @else
                                            <td>
                                                -
                                            </td>
                                        @endif
                                    </tr>
                                    <tr>
                                        <td>FP</td>
                                        <td>{{ $testRuns->where('passed', true)->count() ?? 0 }}</td>
                                        @if($testRuns->count() > 0)
                                            <td>
                                                {{ round(($testRuns->where('passed', true)->count() * 100) / ($testRuns->where('passed', true)->count() + $testRuns->where('passed', false)->count()), 2) }}
                                                %
                                            </td>
                                        @else
                                            <td>
                                                -
                                            </td>
                                        @endif
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-9">
                <div class="card" style="height: 400px; overflow-y: auto;">
                    <div class="card-header">
                        <b>Summary of all machine (Success & Failure)</b>
                    </div>
                    <div class="card-body">
                        <canvas id="myChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-7">
                <div class="card" style="height: 400px; overflow-y: auto; overflow-x: auto;">
                    <div class="card-header">
                        <b>Daily Machine Status</b>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped table-hover table-collapsed">
                            <thead>
                            <tr>
                                <th style="width: 10%">#</th>
                                <th style="width: 30%">Machine</th>
                                <th style="width: 15%">Machine Type</th>
                                <th style="width: 15%">FF</th>
                                <th style="width: 15%">FP</th>
                                <th style="width: 15%">FF Percentage</th>
                            </tr>
                            </thead>

                            <tbody>

                            @if(count($machineStatus) == 0)
                                <tr>
                                    <td colspan="6"><i>No Data</i></td>
                                </tr>
                            @endif

                            @foreach($machineStatus as $key => $machine)
                                <tr class="parent" data-target="#child{{$key}}">
                                    <td>{{ $machine['id'] ?? '' }}</td>
                                    @if(isset($machine['fpy']) && $machine['fpy'] > 20)
                                        <td><span class="badge badge-danger">{{$machine['name']}}</span></td>
                                    @else
                                        <td><span class="badge badge-success">{{$machine['name']}}</span></td>
                                    @endif
                                    <td>{{ $machine['type'] ?? '' }}</td>
                                    <td>{{ $machine['ff'] ?? '' }}</td>
                                    <td>{{ $machine['fp'] ?? '' }}</td>
                                    <td>{{ $machine['fpy'] ?? '' }}</td>
                                </tr>
                                <tr id="child{{ $key }}" class="collapse">
                                    <td colspan="6">
                                        <table
                                            class="table table-bordered table-striped table-hover table-collapsed nested-table">
                                            <thead>
                                            <tr>
                                                <th style="width: 10%">#</th>
                                                <th style="width: 90%">Test Run</th>
                                            </tr>
                                            </thead>

                                            <tbody>
                                            @if(!isset($machine['test_run']))
                                                <tr>
                                                    <td colspan="6"><i>No Data</i></td>
                                                </tr>
                                            @endif

                                            @if(isset($machine['test_run']))
                                                @foreach($machine['test_run'] as $testRunKey => $testRun)
                                                    <tr class="parent" data-target="#children{{$testRunKey}}">
                                                        <td>{{ $testRun['id'] }}</td>
                                                        <td>{{ $testRun['test_run_code'] }}</td>
                                                    </tr>
                                                    <tr id="children{{ $testRunKey }}" class="collapse">
                                                        <td colspan="2">
                                                            <table
                                                                class="table table-bordered table-striped table-hover table-failure nested-table">
                                                                <thead>
                                                                <tr>
                                                                    <th style="width: 10%">#</th>
                                                                    <th style="width: 90%">Parameter Name</th>
                                                                </tr>
                                                                </thead>
                                                                @foreach($testRun['test_parameter_name'] as $indexParameter => $parameter)
                                                                    <tr>
                                                                        <td>
                                                                            <a href="javascript:void(0);">
                                                                                {{ $indexParameter }}
                                                                            </a>
                                                                        </td>
                                                                        <td>
                                                                        <span class="badge-primary">
                                                                            {{ $parameter }}
                                                                        </span>
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </table>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endif
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="card" style="height: 400px; overflow-y: auto;">
                    <div class="card-header">
                        <b>Solution Response</b>
                    </div>
                    <div class="llm-container">
                        <div class="card-body">
                            <i>Response will generated after selecting failure.</i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if(isset($datasets['Z1']))
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <b>ANFIS Prediction</b>
                            <button class="btn btn-primary btn-sync">Sync</button>
                        </div>
                        <div class="card-body" style="overflow-x: auto; overflow-y: auto">
                            <table class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th colspan="2" style="width: 30%">Torque</th>
                                    <th colspan="2" style="width: 30%">Depth</th>
                                    <th rowspan="2" style="width: 20%">Parameter</th>
                                    <th rowspan="2" style="width: 20%">Value</th>
                                </tr>
                                <tr>
                                    <th>#</th>
                                    <th>Value</th>
                                    <th>#</th>
                                    <th>Value</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>
                                        <input type="range" class="form-control torque-value-slider value-slider-torque1"
                                               value="{{$datasets['screwingtorque1']['min_value']}}"
                                               min="{{$datasets['screwingtorque1']['min_value']}}"
                                               max="{{$datasets['screwingtorque1']['max_value']}}"
                                               step="0.01"
                                               data-value-slider-torque="Z1"
                                        >
                                    </td>
                                    <td class="value-predict-Z1">{{$datasets['screwingtorque1']['min_value']}}</td>
                                    <td>
                                        <input type="range" class="form-control depth-value-slider value-slider-depth1"
                                               value="{{$datasets['screwingdepth1']['min_value']}}"
                                               min="{{$datasets['screwingdepth1']['min_value']}}"
                                               max="{{$datasets['screwingdepth1']['max_value']}}"
                                               step="0.01"
                                               data-value-slider-depth="Z1"
                                        >
                                    </td>
                                    <td class="value-predict-Z1-depth">{{$datasets['screwingdepth1']['min_value']}}</td>
                                    <td>Z1</td>
                                    <td class="value-name-Z1">{{$datasets['Z1']['min_value']}}</td>
                                </tr>
                                <tr>
                                    <td>
                                        <input type="range" class="form-control torque-value-slider value-slider-torque2"
                                               value="{{$datasets['screwingtorque2']['min_value']}}"
                                               min="{{$datasets['screwingtorque2']['min_value']}}"
                                               max="{{$datasets['screwingtorque2']['max_value']}}"
                                               step="0.01"
                                               data-value-slider-torque="Z2"
                                        >
                                    </td>
                                    <td class="value-predict-Z2">{{$datasets['screwingtorque2']['min_value']}}</td>
                                    <td>
                                        <input type="range" class="form-control depth-value-slider value-slider-depth2"
                                               value="{{$datasets['screwingdepth2']['min_value']}}"
                                               min="{{$datasets['screwingdepth2']['min_value']}}"
                                               max="{{$datasets['screwingdepth2']['max_value']}}"
                                               step="0.01"
                                               data-value-slider-depth="Z2"
                                        >
                                    </td>
                                    <td class="value-predict-Z2-depth">{{$datasets['screwingdepth2']['min_value']}}</td>
                                    <td>Z2</td>
                                    <td class="value-name-Z2">{{$datasets['Z2']['min_value']}}</td>
                                </tr>
                                <tr>
                                    <td>
                                        <input type="range" class="form-control torque-value-slider value-slider-torque3"
                                               value="{{$datasets['screwingtorque3']['min_value']}}"
                                               min="{{$datasets['screwingtorque3']['min_value']}}"
                                               max="{{$datasets['screwingtorque3']['max_value']}}"
                                               step="0.01"
                                               data-value-slider-torque="Z3"
                                        >
                                    </td>
                                    <td class="value-predict-Z3">{{$datasets['screwingtorque3']['min_value']}}</td>
                                    <td>
                                        <input type="range" class="form-control depth-value-slider value-slider-depth3"
                                               value="{{$datasets['screwingdepth3']['min_value']}}"
                                               min="{{$datasets['screwingdepth3']['min_value']}}"
                                               max="{{$datasets['screwingdepth3']['max_value']}}"
                                               step="0.01"
                                               data-value-slider-depth="Z3"
                                        >
                                    </td>
                                    <td class="value-predict-Z3-depth">{{$datasets['screwingdepth3']['min_value']}}</td>
                                    <td>Z3</td>
                                    <td class="value-name-Z3">{{$datasets['Z3']['min_value']}}</td>
                                </tr>
                                <tr>
                                    <td>
                                        <input type="range" class="form-control torque-value-slider value-slider-torque4"
                                               value="{{$datasets['screwingtorque4']['min_value']}}"
                                               min="{{$datasets['screwingtorque4']['min_value']}}"
                                               max="{{$datasets['screwingtorque4']['max_value']}}"
                                               step="0.01"
                                               data-value-slider-torque="Z4"
                                        >
                                    </td>
                                    <td class="value-predict-Z4">{{$datasets['screwingtorque4']['min_value']}}</td>
                                    <td>
                                        <input type="range" class="form-control depth-value-slider value-slider-depth4"
                                               value="{{$datasets['screwingdepth4']['min_value']}}"
                                               min="{{$datasets['screwingdepth4']['min_value']}}"
                                               max="{{$datasets['screwingdepth4']['max_value']}}"
                                               step="0.01"
                                               data-value-slider-depth="Z4"
                                        >
                                    </td>
                                    <td class="value-predict-Z4-depth">{{$datasets['screwingdepth4']['min_value']}}</td>
                                    <td>Z4</td>
                                    <td class="value-name-Z4">{{$datasets['Z4']['min_value']}}</td>
                                </tr>
                                <tr>
                                    <td>
                                        <input type="range" class="form-control torque-value-slider value-slider-torque5"
                                               value="{{$datasets['screwingtorque5']['min_value']}}"
                                               min="{{$datasets['screwingtorque5']['min_value']}}"
                                               max="{{$datasets['screwingtorque5']['max_value']}}"
                                               step="0.01"
                                               data-value-slider-torque="Z5"
                                        >
                                    </td>
                                    <td class="value-predict-Z5">{{$datasets['screwingtorque5']['min_value']}}</td>
                                    <td>
                                        <input type="range" class="form-control depth-value-slider value-slider-depth5"
                                               value="{{$datasets['screwingdepth5']['min_value']}}"
                                               min="{{$datasets['screwingdepth5']['min_value']}}"
                                               max="{{$datasets['screwingdepth5']['max_value']}}"
                                               step="0.01"
                                               data-value-slider-depth="Z5"
                                        >
                                    </td>
                                    <td class="value-predict-Z5-depth">{{$datasets['screwingdepth5']['min_value']}}</td>
                                    <td>Z5</td>
                                    <td class="value-name-Z5">{{$datasets['Z5']['min_value']}}</td>
                                </tr>
                                <tr>
                                    <td>
                                        <input type="range" class="form-control torque-value-slider value-slider-torque6"
                                               value="{{$datasets['screwingtorque6']['min_value']}}"
                                               min="{{$datasets['screwingtorque6']['min_value']}}"
                                               max="{{$datasets['screwingtorque6']['max_value']}}"
                                               step="0.01"
                                               data-value-slider-torque="Z6"
                                        >
                                    </td>
                                    <td class="value-predict-Z6">{{$datasets['screwingtorque6']['min_value']}}</td>
                                    <td>
                                        <input type="range" class="form-control depth-value-slider value-slider-depth6"
                                               value="{{$datasets['screwingdepth6']['min_value']}}"
                                               min="{{$datasets['screwingdepth6']['min_value']}}"
                                               max="{{$datasets['screwingdepth6']['max_value']}}"
                                               step="0.01"
                                               data-value-slider-depth="Z6"
                                        >
                                    </td>
                                    <td class="value-predict-Z6-depth">{{$datasets['screwingdepth6']['min_value']}}</td>
                                    <td>Z6</td>
                                    <td class="value-name-Z6">{{$datasets['Z6']['min_value']}}</td>
                                </tr>
                                <tr>
                                    <td>
                                        <input type="range" class="form-control torque-value-slider value-slider-torque7"
                                               value="{{$datasets['screwingtorque7']['min_value']}}"
                                               min="{{$datasets['screwingtorque7']['min_value']}}"
                                               max="{{$datasets['screwingtorque7']['max_value']}}"
                                               step="0.01"
                                               data-value-slider-torque="Z7"
                                        >
                                    </td>
                                    <td class="value-predict-Z7">{{$datasets['screwingtorque7']['min_value']}}</td>
                                    <td>
                                        <input type="range" class="form-control depth-value-slider value-slider-depth7"
                                               value="{{$datasets['screwingdepth7']['min_value']}}"
                                               min="{{$datasets['screwingdepth7']['min_value']}}"
                                               max="{{$datasets['screwingdepth7']['max_value']}}"
                                               step="0.01"
                                               data-value-slider-depth="Z7"
                                        >
                                    </td>
                                    <td class="value-predict-Z7-depth">{{$datasets['screwingdepth7']['min_value']}}</td>
                                    <td>Z7</td>
                                    <td class="value-name-Z7">{{$datasets['Z7']['min_value']}}</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
@section('scripts')
    @parent

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('myChart');
        $.get('{{ route('admin.home.getSummaryChart') }}', function (res) {
            const config = {
                type: 'bar',
                data: res,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Values'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Process'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return `${context.dataset.label}: ${context.raw}`;
                                }
                            }
                        }
                    }
                }
            };

            const performanceBarChart = new Chart(ctx, config);
        })

        $(".table-failure tbody tr").on("click", function () {
            const spinner = '<div ' +
                'class="card-body d-flex justify-content-center align-items-center llm-spinner"' +
                'style="height: 200px;">' +
                '<div class="spinner-border" role="status"></div>' +
                '</div>'

            const llmContainer = $(".llm-container")
            llmContainer.html(spinner)

            let id = $(this).find("td:eq(0)").text().trim();
            let url = `{{ route('admin.home.getLlmResponse', ['testParameterId' => 'ID_PLACEHOLDER']) }}`;

            url = url.replace("ID_PLACEHOLDER", id);

            $.get(url, function (res) {
                llmContainer.html('<div class="card-body">' + res + '</div>')
            })
        });

        $(".table-collapsed tr.parent").on("click", function () {
            var target = $(this).data('target');
            $(target).collapse('toggle');
        })

        $(".btn-sync").on("click", function () {
            const userConfirmed = confirm("Are you sure you want to proceed?");
            if (userConfirmed) {
                $.ajax({
                    url: '{{ route('admin.home.syncAnfis') }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {

                    }
                });
            }
        })

        $(".torque-value-slider").on("change", function () {
            const valueSlider = $(this).data('value-slider-torque');

            $(`.value-predict-${valueSlider}`).html($(this).val());

            const dataToSend = {};

            for (let i = 1; i <= 7; i++) {
                dataToSend[`screwingtorque${i}`] = parseFloat($(`.value-predict-Z${i}`).text()).toFixed(2);
                dataToSend[`screwingdepth${i}`] = parseFloat($(`.value-predict-Z${i}-depth`).text()).toFixed(2);
            }

            dataToSend._token = '{{ csrf_token() }}';
            dataToSend.type = 'inverse';

            $.ajax({
                url: '{{ route('admin.home.getAnfis') }}',
                method: 'POST',
                data: dataToSend,
                success: function(response) {
                    const data = response?.data;

                    for (let i = 1; i <= 7; i++) {
                        const z = data?.z?.[`Z${i}`];

                        $(`.value-name-Z${i}`).html(z.toFixed(2));
                    }
                }
            });
        });

        $(".depth-value-slider").on("change", function () {
            const valueSlider = $(this).data('value-slider-depth');
            console.log(valueSlider)

            $(`.value-predict-${valueSlider}-depth`).html($(this).val());

            const dataToSend = {};

            for (let i = 1; i <= 7; i++) {
                dataToSend[`screwingtorque${i}`] = parseFloat($(`.value-predict-Z${i}`).text()).toFixed(2);
                dataToSend[`screwingdepth${i}`] = parseFloat($(`.value-predict-Z${i}-depth`).text()).toFixed(2);
            }

            dataToSend._token = '{{ csrf_token() }}';
            dataToSend.type = 'inverse';

            $.ajax({
                url: '{{ route('admin.home.getAnfis') }}',
                method: 'POST',
                data: dataToSend,
                success: function(response) {
                    const data = response?.data;

                    for (let i = 1; i <= 7; i++) {
                        const z = data?.z?.[`Z${i}`];

                        $(`.value-name-Z${i}`).html(z.toFixed(2));
                    }
                }
            });
        });

    </script>

@endsection
