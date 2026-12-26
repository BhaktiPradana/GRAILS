<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyDatasetParameterRequest;
use App\Http\Requests\StoreDatasetParameterRequest;
use App\Http\Requests\UpdateDatasetParameterRequest;
use App\Models\DatasetParameter;
use App\Models\Machine;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class DatasetParametersController extends Controller
{
    use CsvImportTrait;

    public function index(Request $request)
    {
        abort_if(Gate::denies('dataset_parameter_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $query = DatasetParameter::with(['machine'])->select(sprintf('%s.*', (new DatasetParameter)->table));
            $table = Datatables::of($query);

            $table->addColumn('placeholder', '&nbsp;');
            $table->addColumn('actions', '&nbsp;');

            $table->editColumn('actions', function ($row) {
                $viewGate      = 'dataset_parameter_show';
                $editGate      = 'dataset_parameter_edit';
                $deleteGate    = 'dataset_parameter_delete';
                $crudRoutePart = 'dataset-parameters';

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
                return $row->type ? DatasetParameter::TYPE_SELECT[$row->type] : '';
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

        return view('admin.datasetParameters.index', compact('machines'));
    }

    public function create()
    {
        abort_if(Gate::denies('dataset_parameter_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $machines = Machine::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.datasetParameters.create', compact('machines'));
    }

    public function store(StoreDatasetParameterRequest $request)
    {
        $datasetParameter = DatasetParameter::create($request->all());

        return redirect()->route('admin.dataset-parameters.index');
    }

    public function edit(DatasetParameter $datasetParameter)
    {
        abort_if(Gate::denies('dataset_parameter_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $machines = Machine::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $datasetParameter->load('machine');

        return view('admin.datasetParameters.edit', compact('datasetParameter', 'machines'));
    }

    public function update(UpdateDatasetParameterRequest $request, DatasetParameter $datasetParameter)
    {
        $datasetParameter->update($request->all());

        return redirect()->route('admin.dataset-parameters.index');
    }

    public function show(DatasetParameter $datasetParameter)
    {
        abort_if(Gate::denies('dataset_parameter_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $datasetParameter->load('machine');

        return view('admin.datasetParameters.show', compact('datasetParameter'));
    }

    public function destroy(DatasetParameter $datasetParameter)
    {
        abort_if(Gate::denies('dataset_parameter_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $datasetParameter->delete();

        return back();
    }

    public function massDestroy(MassDestroyDatasetParameterRequest $request)
    {
        $datasetParameters = DatasetParameter::find(request('ids'));

        foreach ($datasetParameters as $datasetParameter) {
            $datasetParameter->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
