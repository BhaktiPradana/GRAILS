<?php

namespace App\Imports;

use App\Models\DatasetParameter;
use App\Models\DatasetParameterValue;
use App\Models\Failure;
use App\Models\Machine;
use App\Models\ProductionPlan;
use App\Models\Solution;
use App\Models\TestParameter;
use App\Models\TestPlan;
use App\Models\TestRun;
use App\Models\TestRunResult;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class MasterDataImport implements ToCollection, WithChunkReading
{

    protected $dataTypes;
    protected $collections;

    protected $PARAMETER_NAME_ROW_INDEX;
    protected $PARAMETER_MINVAL_ROW_INDEX;
    protected $PARAMETER_MAXVAL_ROW_INDEX;
    protected $PARAMETER_ROW_START;
    protected $MACHINE_COLUMN;
    protected $TEST_PLAN_GROUP_COLUMN;
    protected $TEST_PLAN_NAME_COLUMN;
    protected $TEST_PLAN_VERSION_COLUMN;

    public function __construct($dataTypes)
    {
        $this->dataTypes = $dataTypes;

        $this->PARAMETER_NAME_ROW_INDEX = 1;
        $this->PARAMETER_MINVAL_ROW_INDEX = 2;
        $this->PARAMETER_MAXVAL_ROW_INDEX = 3;
        $this->PARAMETER_ROW_START = 4;
        $this->MACHINE_COLUMN = 6;
        $this->TEST_PLAN_GROUP_COLUMN = 5;
        $this->TEST_PLAN_NAME_COLUMN = 6;
        $this->TEST_PLAN_VERSION_COLUMN = 7;
    }

    public function collection(Collection $collection)
    {
        $this->collections = $collection->toArray();
        if ($this->dataTypes == 'mes') {
            $this->importMes($this->collections);
        }

        if ($this->dataTypes == 'solution') {
            foreach ($this->collections as $index => $row) {

                if ($index == 0 || $row[1] == null) continue;

                $machine = Machine::where('name', $row[1])->first();
                if ($machine == null) {
                    $machine = Machine::create([
                        'name' => $row[1],
                    ]);
                }

                $failure = Failure::create([
                    'code' => 'ER' . $row[0],
                    'machine_id' => $machine->id,
                    'failure_type' => null,
                    'failure_description' => $row[2],
                    'technician_id' => null,
                    'test_parameter_id' => null,
                ]);

                $solution = [
                    'failure_id' => $failure->id,
                    'reasoning' => $row[3],
                ];

                if ($row[4] != null) {
                    $solution['solution'] = $row[4];
                    Solution::create($solution);
                }

                if ($row[5] != null) {
                    $solution['solution'] = $row[5];
                    Solution::create($solution);
                }

                if ($row[6] != null) {
                    $solution['solution'] = $row[6];
                    Solution::create($solution);
                }
            }
        }

        if ($this->dataTypes == 'datasets') {
            $createdDataSetParameter = [];

            foreach ($this->collections as $index => $row) {
                if ($index == 0) {

                    foreach ($row as $columnIndex => $columns) {
                        if ($columns != null) {
                            $createdDataSetParameter[$columnIndex] = DatasetParameter::create([
                                'name' => $columns,
                                'type' => 'range',
                                'min_value' => 0,
                                'max_value' => 0,
                            ]);
                        }
                    }

                } else {

                    foreach ($createdDataSetParameter as $columnIndex => $column) {
                        DatasetParameterValue::create([
                            'dataset_parameter_id' => $column->id,
                            'value' => $row[$columnIndex],
                        ]);
                    }
                }
            }

            if (count($createdDataSetParameter) > 0) {
                foreach ($createdDataSetParameter as $item) {
                    $datesetParam = DatasetParameter::where('id', $item->id)->first();
                    if ($datesetParam != null) {
                        $datasetParamValueMax = DatasetParameterValue::with('dataset_parameter')
                            ->where('dataset_parameter_id', $datesetParam->id)->max('value');
                        $datasetParamValueMin = DatasetParameterValue::with('dataset_parameter')
                            ->where('dataset_parameter_id', $datesetParam->id)->min('value');

                        $datesetParam->update([
                            'min_value' => $datasetParamValueMin,
                            'max_value' => $datasetParamValueMax,
                        ]);
                    }
                }
            }
        }
    }

    private function importMes($collections)
    {
        $machine = null;

        $productionPlan = null;

        $testPlan = null;

        $testParameters = [];

        if ($collections != null && isset($collections[$this->PARAMETER_ROW_START][$this->MACHINE_COLUMN])) {
            $machineName = $collections[$this->PARAMETER_ROW_START][$this->MACHINE_COLUMN];
            $machine = Machine::where('name', $machineName)->first();

            if ($machine == null) {
                $machine = Machine::create([
                    'name' => $machineName,
                ]);
            }
        }

        if ($machine) {
            $productionPlan = ProductionPlan::whereDate('created_at', Carbon::today())
                ->where('machine_id', $machine->id)
                ->first();

            if ($productionPlan == null) {
                $productionPlan = ProductionPlan::create([
                    'product_name' => 'Unnamed',
                    'machine_id' => $machine->id
                ]);
            }
        }

        if ($productionPlan) {
            $testPlan = TestPlan::create([
                'name' => $collections[$this->PARAMETER_ROW_START][$this->TEST_PLAN_NAME_COLUMN],
                'group' => $collections[$this->PARAMETER_ROW_START][$this->TEST_PLAN_GROUP_COLUMN],
                'version' => $collections[$this->PARAMETER_ROW_START][$this->TEST_PLAN_VERSION_COLUMN],
                'production_plan_id' => $productionPlan->id,
            ]);
        }

        if ($testPlan) {
            foreach ($collections[$this->PARAMETER_NAME_ROW_INDEX] as $index => $row) {
                if ($index > 10 && isset($row)) {
                    $testParameterMin = $collections[$this->PARAMETER_MINVAL_ROW_INDEX][$index];
                    $testParameterMax = $collections[$this->PARAMETER_MAXVAL_ROW_INDEX][$index];

                    $testParameter = TestParameter::where('name', $row)->first();
                    if ($testParameter == null) {
                        $testParameter = TestParameter::create([
                            'name' => $row,
                            'type' => 'range',
                            'min_value' => $testParameterMin,
                            'max_value' => $testParameterMax,
                            'machine_id' => $machine->id,
                        ]);
                    }

                    $testParameters[$index] = $testParameter->id;
                }
            }
        }

        if (count($testParameters) > 0) {
            foreach ($collections as $collectionIndex => $collection) {
                if ($collectionIndex >= $this->PARAMETER_ROW_START) {
                    if (!isset($collection[0])) continue;

                    $testRun = TestRun::create([
                        'test_run_code' => $collection[0],
                        'test_run_type' => $collection[1] ?? "",
                        'process_class' => $collection[2] ?? "",
                        'date_time' => $collection[3] ?? "",
                        'result' => $collection[4] ?? "",
                        'station' => $collection[8] ?? null,
                        'order' => $collection[9] ?? null,
                        'material' => $collection[10] ?? null,
                        'test_plan_id' => $testPlan->id,
                    ]);

                    if ($testRun) {
                        $testRunResults = [];
                        foreach ($testParameters as $testParameterIndex => $testParameterId) {
                            $testRunResults[] = [
                                'test_run_id' => $testRun->id,
                                'test_parameters_id' => $testParameterId,
                                'value' => $collection[$testParameterIndex],
                            ];
                        }

                        $testRunResultChunk = array_chunk($testRunResults, 100);
                        foreach ($testRunResultChunk as $insertedTestRunResult) {
                            TestRunResult::insert($insertedTestRunResult);
                        }
                    }
                }
            }
        }
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}

