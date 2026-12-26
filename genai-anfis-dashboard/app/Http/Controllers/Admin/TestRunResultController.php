<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyTestRunResultRequest;
use App\Http\Requests\StoreTestRunResultRequest;
use App\Http\Requests\UpdateTestRunResultRequest;
use App\Models\TestParameter;
use App\Models\TestRun;
use App\Models\TestRunResult;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class TestRunResultController extends Controller
{
    use CsvImportTrait;

    public function index(Request $request)
    {
        abort_if(Gate::denies('test_run_result_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $query = TestRunResult::with(['test_run', 'test_parameters'])->select(sprintf('%s.*', (new TestRunResult)->table));
            $table = Datatables::of($query);

            $table->addColumn('placeholder', '&nbsp;');
            $table->addColumn('actions', '&nbsp;');

            $table->editColumn('actions', function ($row) {
                $viewGate      = 'test_run_result_show';
                $editGate      = 'test_run_result_edit';
                $deleteGate    = 'test_run_result_delete';
                $crudRoutePart = 'test-run-results';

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
            $table->addColumn('test_run_test_run_code', function ($row) {
                return $row->test_run ? $row->test_run->test_run_code : '';
            });

            $table->addColumn('test_parameters_name', function ($row) {
                return $row->test_parameters ? $row->test_parameters->name : '';
            });

            $table->editColumn('value', function ($row) {
                return $row->value ? $row->value : '';
            });

            $table->rawColumns(['actions', 'placeholder', 'test_run', 'test_parameters']);

            return $table->make(true);
        }

        $test_runs       = TestRun::get();
        $test_parameters = TestParameter::get();

        return view('admin.testRunResults.index', compact('test_runs', 'test_parameters'));
    }

    public function create()
    {
        abort_if(Gate::denies('test_run_result_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $test_runs = TestRun::pluck('test_run_code', 'id')->prepend(trans('global.pleaseSelect'), '');

        $test_parameters = TestParameter::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.testRunResults.create', compact('test_parameters', 'test_runs'));
    }

    public function store(StoreTestRunResultRequest $request)
    {
        $testRunResult = TestRunResult::create($request->all());

        return redirect()->route('admin.test-run-results.index');
    }

    public function edit(TestRunResult $testRunResult)
    {
        abort_if(Gate::denies('test_run_result_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $test_runs = TestRun::pluck('test_run_code', 'id')->prepend(trans('global.pleaseSelect'), '');

        $test_parameters = TestParameter::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $testRunResult->load('test_run', 'test_parameters');

        return view('admin.testRunResults.edit', compact('testRunResult', 'test_parameters', 'test_runs'));
    }

    public function update(UpdateTestRunResultRequest $request, TestRunResult $testRunResult)
    {
        $testRunResult->update($request->all());

        return redirect()->route('admin.test-run-results.index');
    }

    public function show(TestRunResult $testRunResult)
    {
        abort_if(Gate::denies('test_run_result_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testRunResult->load('test_run', 'test_parameters');

        return view('admin.testRunResults.show', compact('testRunResult'));
    }

    public function destroy(TestRunResult $testRunResult)
    {
        abort_if(Gate::denies('test_run_result_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testRunResult->delete();

        return back();
    }

    public function massDestroy(MassDestroyTestRunResultRequest $request)
    {
        $testRunResults = TestRunResult::find(request('ids'));

        foreach ($testRunResults as $testRunResult) {
            $testRunResult->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
