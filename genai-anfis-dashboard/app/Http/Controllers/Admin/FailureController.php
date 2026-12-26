<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyFailureRequest;
use App\Http\Requests\StoreFailureRequest;
use App\Http\Requests\UpdateFailureRequest;
use App\Models\Failure;
use App\Models\Machine;
use App\Models\Technician;
use App\Models\TestParameter;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class FailureController extends Controller
{
    use CsvImportTrait;

    public function index(Request $request)
    {
        abort_if(Gate::denies('failure_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $query = Failure::with(['machine', 'technician', 'test_parameter'])->select(sprintf('%s.*', (new Failure)->table));
            $table = Datatables::of($query);

            $table->addColumn('placeholder', '&nbsp;');
            $table->addColumn('actions', '&nbsp;');

            $table->editColumn('actions', function ($row) {
                $viewGate      = 'failure_show';
                $editGate      = 'failure_edit';
                $deleteGate    = 'failure_delete';
                $crudRoutePart = 'failures';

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
            $table->editColumn('code', function ($row) {
                return $row->code ? $row->code : '';
            });
            $table->addColumn('machine_name', function ($row) {
                return $row->machine ? $row->machine->name : '';
            });

            $table->editColumn('failure_type', function ($row) {
                return $row->failure_type ? $row->failure_type : '';
            });
            $table->editColumn('failure_description', function ($row) {
                return $row->failure_description ? $row->failure_description : '';
            });
            $table->addColumn('technician_name', function ($row) {
                return $row->technician ? $row->technician->name : '';
            });

            $table->addColumn('test_parameter_name', function ($row) {
                return $row->test_parameter ? $row->test_parameter->name : '';
            });

            $table->rawColumns(['actions', 'placeholder', 'machine', 'technician', 'test_parameter']);

            return $table->make(true);
        }

        $machines        = Machine::get();
        $technicians     = Technician::get();
        $test_parameters = TestParameter::get();

        return view('admin.failures.index', compact('machines', 'technicians', 'test_parameters'));
    }

    public function create()
    {
        abort_if(Gate::denies('failure_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $machines = Machine::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $technicians = Technician::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $test_parameters = TestParameter::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.failures.create', compact('machines', 'technicians', 'test_parameters'));
    }

    public function store(StoreFailureRequest $request)
    {
        $failure = Failure::create($request->all());

        return redirect()->route('admin.failures.index');
    }

    public function edit(Failure $failure)
    {
        abort_if(Gate::denies('failure_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $machines = Machine::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $technicians = Technician::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $test_parameters = TestParameter::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $failure->load('machine', 'technician', 'test_parameter');

        return view('admin.failures.edit', compact('failure', 'machines', 'technicians', 'test_parameters'));
    }

    public function update(UpdateFailureRequest $request, Failure $failure)
    {
        $failure->update($request->all());

        return redirect()->route('admin.failures.index');
    }

    public function show(Failure $failure)
    {
        abort_if(Gate::denies('failure_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $failure->load('machine', 'technician', 'test_parameter');

        return view('admin.failures.show', compact('failure'));
    }

    public function destroy(Failure $failure)
    {
        abort_if(Gate::denies('failure_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $failure->delete();

        return back();
    }

    public function massDestroy(MassDestroyFailureRequest $request)
    {
        $failures = Failure::find(request('ids'));

        foreach ($failures as $failure) {
            $failure->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
