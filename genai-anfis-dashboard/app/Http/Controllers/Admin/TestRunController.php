<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyTestRunRequest;
use App\Http\Requests\StoreTestRunRequest;
use App\Http\Requests\UpdateTestRunRequest;
use App\Models\TestParameter;
use App\Models\TestPlan;
use App\Models\TestRun;
use App\Models\TestRunResult;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class TestRunController extends Controller
{
    use CsvImportTrait;

    public function index(Request $request)
    {
        abort_if(Gate::denies('test_run_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $query = TestRun::with(['test_plan'])->select(sprintf('%s.*', (new TestRun)->table));
            $table = Datatables::of($query);

            $table->addColumn('placeholder', '&nbsp;');
            $table->addColumn('actions', '&nbsp;');

            $table->editColumn('actions', function ($row) {
                $viewGate = 'test_run_show';
                $editGate = 'test_run_edit';
                $deleteGate = 'test_run_delete';
                $crudRoutePart = 'test-runs';

                return view('partials.datatablesActions', compact(
                    'viewGate',
                    'editGate',
                    'deleteGate',
                    'crudRoutePart',
                    'row'
                ));
            });

            $table->editColumn('id', function ($row) {
                return $row->id ? $row->id : '';
            });
            $table->editColumn('test_run_code', function ($row) {
                return $row->test_run_code ? '<a href="' . route('admin.test-runs.show', ['test_run' => $row->id])
                    . '">' . $row->test_run_code . '</a>' : '';
            });
            $table->editColumn('test_run_type', function ($row) {
                return $row->test_run_type ? $row->test_run_type : '';
            });
            $table->editColumn('process_class', function ($row) {
                return $row->process_class ? $row->process_class : '';
            });
            $table->editColumn('date_time', function ($row) {
                return $row->date_time ? $row->date_time : '';
            });
            $table->editColumn('result', function ($row) {
                return $row->result ? ('<span class="badge-' . ($row->result == 'P' ? "success" : "danger")
                    . '">' . ($row->result == 'P' ? "Passed" : "Failed") . '</span>') : '';
            });
            $table->addColumn('test_plan_name', function ($row) {
                return $row->test_plan ? $row->test_plan->name : '';
            });

            $table->editColumn('station', function ($row) {
                return $row->station ? $row->station : '';
            });
            $table->editColumn('order', function ($row) {
                return $row->order ? $row->order : '';
            });
            $table->editColumn('material', function ($row) {
                return $row->material ? $row->material : '';
            });

            $table->rawColumns(['actions', 'placeholder', 'result', 'test_plan', 'test_run_code']);

            return $table->make(true);
        }

        $test_plans = TestPlan::get();

        return view('admin.testRuns.index', compact('test_plans'));
    }

    public function create()
    {
        abort_if(Gate::denies('test_run_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $test_plans = TestPlan::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.testRuns.create', compact('test_plans'));
    }

    public function store(StoreTestRunRequest $request)
    {
        $testRun = TestRun::create($request->all());

        return redirect()->route('admin.test-runs.index');
    }

    public function edit(TestRun $testRun)
    {
        abort_if(Gate::denies('test_run_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $test_plans = TestPlan::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $testRun->load('test_plan');

        return view('admin.testRuns.edit', compact('testRun', 'test_plans'));
    }

    public function update(UpdateTestRunRequest $request, TestRun $testRun)
    {
        $testRun->update($request->all());

        return redirect()->route('admin.test-runs.index');
    }

    public function show(TestRun $testRun)
    {
        abort_if(Gate::denies('test_run_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testRun->load('test_plan', 'test_plan.production_plan', 'test_plan.production_plan.machine');

        $testRunResult = TestRunResult::with('test_parameters')->where('test_run_id', $testRun->id)
            ->get();

        $testParameters = null;
        if ($testRun->test_plan != null && $testRun->test_plan->production_plan != null) {
            $testParameters = TestParameter::where('machine_id', $testRun->test_plan->production_plan->machine_id)
                ->get();
        }

        return view('admin.testRuns.show', compact('testRun', 'testRunResult', 'testParameters'));
    }

    public function destroy(TestRun $testRun)
    {
        abort_if(Gate::denies('test_run_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testRun->delete();

        return back();
    }

    public function massDestroy(MassDestroyTestRunRequest $request)
    {
        $testRuns = TestRun::find(request('ids'));

        foreach ($testRuns as $testRun) {
            $testRun->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
