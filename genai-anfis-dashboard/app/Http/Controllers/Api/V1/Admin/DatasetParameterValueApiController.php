<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDatasetParameterValueRequest;
use App\Http\Requests\UpdateDatasetParameterValueRequest;
use App\Http\Resources\Admin\DatasetParameterValueResource;
use App\Models\DatasetParameterValue;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DatasetParameterValueApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('dataset_parameter_value_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new DatasetParameterValueResource(DatasetParameterValue::with(['dataset_parameter'])->get());
    }

    public function store(StoreDatasetParameterValueRequest $request)
    {
        $datasetParameterValue = DatasetParameterValue::create($request->all());

        return (new DatasetParameterValueResource($datasetParameterValue))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(DatasetParameterValue $datasetParameterValue)
    {
        abort_if(Gate::denies('dataset_parameter_value_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new DatasetParameterValueResource($datasetParameterValue->load(['dataset_parameter']));
    }

    public function update(UpdateDatasetParameterValueRequest $request, DatasetParameterValue $datasetParameterValue)
    {
        $datasetParameterValue->update($request->all());

        return (new DatasetParameterValueResource($datasetParameterValue))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(DatasetParameterValue $datasetParameterValue)
    {
        abort_if(Gate::denies('dataset_parameter_value_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $datasetParameterValue->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
