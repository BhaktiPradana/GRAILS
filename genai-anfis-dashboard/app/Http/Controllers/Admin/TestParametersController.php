<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyTestParameterRequest;
use App\Http\Requests\StoreTestParameterRequest;
use App\Http\Requests\UpdateTestParameterRequest;
use App\Models\Machine;
use App\Models\TestParameter;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class TestParametersController extends Controller
{
    use CsvImportTrait;

    public function index(Request $request)
    {
        abort_if(Gate::denies('test_parameter_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $query = TestParameter::with(['machine'])->select(sprintf('%s.*', (new TestParameter)->table));
            $table = Datatables::of($query);

            $table->addColumn('placeholder', '&nbsp;');
            $table->addColumn('actions', '&nbsp;');

            $table->editColumn('actions', function ($row) {
                $viewGate      = 'test_parameter_show';
                $editGate      = 'test_parameter_edit';
                $deleteGate    = 'test_parameter_delete';
                $crudRoutePart = 'test-parameters';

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
            $table->editColumn('name', function ($row) {
                return $row->name ? $row->name : '';
            });
            $table->editColumn('type', function ($row) {
                return $row->type ? TestParameter::TYPE_SELECT[$row->type] : '';
            });
            $table->editColumn('min_value', function ($row) {
                return $row->min_value ? $row->min_value : '';
            });
            $table->editColumn('max_value', function ($row) {
                return $row->max_value ? $row->max_value : '';
            });
            $table->addColumn('machine_name', function ($row) {
                return $row->machine ? $row->machine->name : '';
            });

            $table->rawColumns(['actions', 'placeholder', 'machine']);

            return $table->make(true);
        }

        $machines = Machine::get();

        return view('admin.testParameters.index', compact('machines'));
    }

    public function create()
    {
        abort_if(Gate::denies('test_parameter_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $machines = Machine::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.testParameters.create', compact('machines'));
    }

    public function store(StoreTestParameterRequest $request)
    {
        $testParameter = TestParameter::create($request->all());

        return redirect()->route('admin.test-parameters.index');
    }

    public function edit(TestParameter $testParameter)
    {
        abort_if(Gate::denies('test_parameter_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $machines = Machine::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $testParameter->load('machine');

        return view('admin.testParameters.edit', compact('machines', 'testParameter'));
    }

    public function update(UpdateTestParameterRequest $request, TestParameter $testParameter)
    {
        $testParameter->update($request->all());

        return redirect()->route('admin.test-parameters.index');
    }

    public function show(TestParameter $testParameter)
    {
        abort_if(Gate::denies('test_parameter_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testParameter->load('machine');

        return view('admin.testParameters.show', compact('testParameter'));
    }

    public function destroy(TestParameter $testParameter)
    {
        abort_if(Gate::denies('test_parameter_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testParameter->delete();

        return back();
    }

    public function massDestroy(MassDestroyTestParameterRequest $request)
    {
        $testParameters = TestParameter::find(request('ids'));

        foreach ($testParameters as $testParameter) {
            $testParameter->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
