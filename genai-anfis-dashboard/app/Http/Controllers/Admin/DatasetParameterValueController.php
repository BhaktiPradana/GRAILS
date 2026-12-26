<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyDatasetParameterValueRequest;
use App\Http\Requests\StoreDatasetParameterValueRequest;
use App\Http\Requests\UpdateDatasetParameterValueRequest;
use App\Models\DatasetParameter;
use App\Models\DatasetParameterValue;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class DatasetParameterValueController extends Controller
{
    use CsvImportTrait;

    public function index(Request $request)
    {
        abort_if(Gate::denies('dataset_parameter_value_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $query = DatasetParameterValue::with(['dataset_parameter'])->select(sprintf('%s.*', (new DatasetParameterValue)->table));
            $table = Datatables::of($query);

            $table->addColumn('placeholder', '&nbsp;');
            $table->addColumn('actions', '&nbsp;');

            $table->editColumn('actions', function ($row) {
                $viewGate      = 'dataset_parameter_value_show';
                $editGate      = 'dataset_parameter_value_edit';
                $deleteGate    = 'dataset_parameter_value_delete';
                $crudRoutePart = 'dataset-parameter-values';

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
            $table->addColumn('dataset_parameter_name', function ($row) {
                return $row->dataset_parameter ? $row->dataset_parameter->name : '';
            });

            $table->editColumn('value', function ($row) {
                return $row->value ? $row->value : '';
            });

            $table->rawColumns(['actions', 'placeholder', 'dataset_parameter']);

            return $table->make(true);
        }

        $dataset_parameters = DatasetParameter::get();

        return view('admin.datasetParameterValues.index', compact('dataset_parameters'));
    }

    public function create()
    {
        abort_if(Gate::denies('dataset_parameter_value_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $dataset_parameters = DatasetParameter::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.datasetParameterValues.create', compact('dataset_parameters'));
    }

    public function store(StoreDatasetParameterValueRequest $request)
    {
        $datasetParameterValue = DatasetParameterValue::create($request->all());

        return redirect()->route('admin.dataset-parameter-values.index');
    }

    public function edit(DatasetParameterValue $datasetParameterValue)
    {
        abort_if(Gate::denies('dataset_parameter_value_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $dataset_parameters = DatasetParameter::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $datasetParameterValue->load('dataset_parameter');

        return view('admin.datasetParameterValues.edit', compact('datasetParameterValue', 'dataset_parameters'));
    }

    public function update(UpdateDatasetParameterValueRequest $request, DatasetParameterValue $datasetParameterValue)
    {
        $datasetParameterValue->update($request->all());

        return redirect()->route('admin.dataset-parameter-values.index');
    }

    public function show(DatasetParameterValue $datasetParameterValue)
    {
        abort_if(Gate::denies('dataset_parameter_value_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $datasetParameterValue->load('dataset_parameter');

        return view('admin.datasetParameterValues.show', compact('datasetParameterValue'));
    }

    public function destroy(DatasetParameterValue $datasetParameterValue)
    {
        abort_if(Gate::denies('dataset_parameter_value_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $datasetParameterValue->delete();

        return back();
    }

    public function massDestroy(MassDestroyDatasetParameterValueRequest $request)
    {
        $datasetParameterValues = DatasetParameterValue::find(request('ids'));

        foreach ($datasetParameterValues as $datasetParameterValue) {
            $datasetParameterValue->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
