<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyMachineRequest;
use App\Http\Requests\StoreMachineRequest;
use App\Http\Requests\UpdateMachineRequest;
use App\Models\Machine;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class MachineController extends Controller
{
    use CsvImportTrait;

    public function index(Request $request)
    {
        abort_if(Gate::denies('machine_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $query = Machine::query()->select(sprintf('%s.*', (new Machine)->table));
            $table = Datatables::of($query);

            $table->addColumn('placeholder', '&nbsp;');
            $table->addColumn('actions', '&nbsp;');

            $table->editColumn('actions', function ($row) {
                $viewGate      = 'machine_show';
                $editGate      = 'machine_edit';
                $deleteGate    = 'machine_delete';
                $crudRoutePart = 'machines';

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
                return $row->type ? $row->type : '';
            });

            $table->rawColumns(['actions', 'placeholder']);

            return $table->make(true);
        }

        return view('admin.machines.index');
    }

    public function create()
    {
        abort_if(Gate::denies('machine_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.machines.create');
    }

    public function store(StoreMachineRequest $request)
    {
        $machine = Machine::create($request->all());

        return redirect()->route('admin.machines.index');
    }

    public function edit(Machine $machine)
    {
        abort_if(Gate::denies('machine_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.machines.edit', compact('machine'));
    }

    public function update(UpdateMachineRequest $request, Machine $machine)
    {
        $machine->update($request->all());

        return redirect()->route('admin.machines.index');
    }

    public function show(Machine $machine)
    {
        abort_if(Gate::denies('machine_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.machines.show', compact('machine'));
    }

    public function destroy(Machine $machine)
    {
        abort_if(Gate::denies('machine_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $machine->delete();

        return back();
    }

    public function massDestroy(MassDestroyMachineRequest $request)
    {
        $machines = Machine::find(request('ids'));

        foreach ($machines as $machine) {
            $machine->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
