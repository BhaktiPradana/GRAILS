<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyTechnicianRequest;
use App\Http\Requests\StoreTechnicianRequest;
use App\Http\Requests\UpdateTechnicianRequest;
use App\Models\Technician;
use App\Models\User;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class TechnicianController extends Controller
{
    use CsvImportTrait;

    public function index(Request $request)
    {
        abort_if(Gate::denies('technician_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $query = Technician::with(['user'])->select(sprintf('%s.*', (new Technician)->table));
            $table = Datatables::of($query);

            $table->addColumn('placeholder', '&nbsp;');
            $table->addColumn('actions', '&nbsp;');

            $table->editColumn('actions', function ($row) {
                $viewGate      = 'technician_show';
                $editGate      = 'technician_edit';
                $deleteGate    = 'technician_delete';
                $crudRoutePart = 'technicians';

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
            $table->addColumn('user_name', function ($row) {
                return $row->user ? $row->user->name : '';
            });

            $table->rawColumns(['actions', 'placeholder', 'user']);

            return $table->make(true);
        }

        $users = User::get();

        return view('admin.technicians.index', compact('users'));
    }

    public function create()
    {
        abort_if(Gate::denies('technician_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $users = User::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.technicians.create', compact('users'));
    }

    public function store(StoreTechnicianRequest $request)
    {
        $technician = Technician::create($request->all());

        return redirect()->route('admin.technicians.index');
    }

    public function edit(Technician $technician)
    {
        abort_if(Gate::denies('technician_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $users = User::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $technician->load('user');

        return view('admin.technicians.edit', compact('technician', 'users'));
    }

    public function update(UpdateTechnicianRequest $request, Technician $technician)
    {
        $technician->update($request->all());

        return redirect()->route('admin.technicians.index');
    }

    public function show(Technician $technician)
    {
        abort_if(Gate::denies('technician_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $technician->load('user');

        return view('admin.technicians.show', compact('technician'));
    }

    public function destroy(Technician $technician)
    {
        abort_if(Gate::denies('technician_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $technician->delete();

        return back();
    }

    public function massDestroy(MassDestroyTechnicianRequest $request)
    {
        $technicians = Technician::find(request('ids'));

        foreach ($technicians as $technician) {
            $technician->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
