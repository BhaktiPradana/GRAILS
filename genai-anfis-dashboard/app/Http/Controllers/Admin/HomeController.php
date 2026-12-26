<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Traits\AnfisTrait;
use App\Http\Controllers\Traits\LlmTrait;
use App\Models\DatasetParameter;
use App\Models\Failure;
use App\Models\Machine;
use App\Models\ProductionPlan;
use App\Models\TestParameter;
use App\Models\TestPlan;
use App\Models\TestRun;
use App\Models\TestRunResult;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PHPUnit\Util\Test;
use Symfony\Component\HttpFoundation\Response;

class HomeController
{
    use LlmTrait, AnfisTrait;

    public function index()
    {
        $productionPlan = ProductionPlan::whereDate('created_at', Carbon::today())->get();

        $testRuns = TestRun::whereDate('created_at', Carbon::today())->get();

        $machineStatus = Machine::all()->toArray();

        foreach ($machineStatus as $key => $value) {
            $testRun = TestRun::with('test_plan', 'test_plan.production_plan')
                ->whereDate('created_at', Carbon::today())
                ->whereHas('test_plan.production_plan', function ($query) use ($value) {
                    $query->where('machine_id', $value['id']);
                })
                ->get();

            $machineStatus[$key]['ff'] = $testRun->where('result', 'F')->count();
            $machineStatus[$key]['fp'] = $testRun->where('result', 'P')->count();
            $machineStatus[$key]['fp'] += $testRun->where('result', null)->count();

            $ftotal = ($machineStatus[$key]['ff'] + $machineStatus[$key]['fp']) != 0 ? ($machineStatus[$key]['ff'] + $machineStatus[$key]['fp']) : 1;
            $machineStatus[$key]['fpy'] = round(($machineStatus[$key]['ff'] * 100) / $ftotal, 2);

            foreach ($testRun->where('result', 'F') as $testRunIndex => $testRun) {
                $testParameterIds = TestRunResult::with('test_parameters')
                    ->where('test_run_id', $testRun->id)
                    ->whereHas('test_parameters', function ($query) {
                        $query->whereColumn('test_run_results.value', '<', 'test_parameters.min_value')
                            ->orWhereColumn('test_run_results.value', '>', 'test_parameters.max_value');
                    })
                    ->distinct()
                    ->pluck('test_parameters_id');

                $machineStatus[$key]['test_run'][$testRunIndex] = $testRun->toArray();
                $machineStatus[$key]['test_run'][$testRunIndex]['test_parameter_name'] =
                    TestParameter::whereIn('id', $testParameterIds)
                        ->where('machine_id', $value['id'])
                        ->distinct()
                        ->pluck('name', 'id');
            }
        }

        $datasets = [];
        $datasetParam = DatasetParameter::all();

        if ($datasetParam->count() > 0) {
            foreach ($datasetParam as $value) {
                $datasets[$value->name] = [
                    'name' => $value->name,
                    'min_value' => $value->min_value,
                    'max_value' => $value->max_value,
                ];
            }
        }

        return view('home', compact('productionPlan', 'testRuns', 'machineStatus', 'datasets'));
    }

    public function getAnfis(Request $request)
    {
        $predict = $this->predict($request->get('type'), request()->except(['_token', 'type']));

        if (isset($predict['error'])) $this->prepare();

        return response()->json($predict);
    }

    public function syncAnfis()
    {
        return $this->prepare();
    }

    public function getLlmResponse(Request $request, $testParameterId)
    {
        if ($request->ajax()) {
            $mode = $request->query('mode');

            if ($mode == 'force') {

            } else {
                $testParameter = TestParameter::with('machine')
                    ->where('id', $testParameterId)
                    ->first();

                if ($testParameter) {
                    $textParameterName = preg_match("/^[a-zA-Z_]+/", $testParameter->name, $matches) ? $matches[0] : '';

                    $failure = Failure::with('test_parameter', 'machine')
                        ->where('failure_description', 'LIKE', '%' . rtrim($textParameterName, '_') . '%')
                        ->orWhere('test_parameter_id', $testParameter->id)
                        ->first();

                    $this->appendVectors();

                    if (!$failure) {
                        return response()->json(['There no result for parameters ' . $testParameter->name .
                            ', you can create the failure dataset <a href="' . route('admin.failures.index') . '">here</a>.'
                        ]);
                    } else {
                        $llmResponse = $this->getSolutionFailureLlm($failure->failure_description . ' at machine '
                            . $failure->machine->name);

                        return response()->json([$llmResponse['textResponse'] ?? $llmResponse]);
                    }
                } else return response()->json(['Something went wrong.']);
            }

        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function getSummaryChart(Request $request)
    {
        $machine = Machine::all();

        $ff = [];
        $fp = [];

        foreach ($machine as $key => $value) {
            $testRun = TestRun::with('test_plan', 'test_plan.production_plan')
                ->whereDate('created_at', Carbon::today())
                ->whereHas('test_plan.production_plan', function ($query) use ($value) {
                    $query->where('machine_id', $value->id);
                })
                ->get();

            $ff[] = $testRun->where('result', 'F')->count() ;
            $fp[] = $testRun->where('result', 'P')->count() + $testRun->where('result', null)->count();
        }

        return [
            'labels' => $machine->pluck('name')->toArray(),
            'datasets' => [
                [
                    'label' => 'FF',
                    'data' => $ff,
                    'backgroundColor' => 'rgba(255, 99, 132, 0.6)',
                    'borderColor' => 'rgba(255, 99, 132, 1)',
                    'borderWidth' => 1
                ],
                [
                    'label' => 'FP',
                    'data' => $fp,
                    'backgroundColor' => 'rgba(54, 162, 235, 0.6)',
                    'borderColor' => 'rgba(54, 162, 235, 1)',
                    'borderWidth' => 1
                ]
            ]
        ];
    }
}
