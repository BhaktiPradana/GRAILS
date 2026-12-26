<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDatasetParameterRequest;
use App\Http\Requests\UpdateDatasetParameterRequest;
use App\Http\Resources\Admin\DatasetParameterResource;
use App\Models\DatasetParameter;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DatasetParametersApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('dataset_parameter_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new DatasetParameterResource(DatasetParameter::with(['machine'])->get());
    }

    public function store(StoreDatasetParameterRequest $request)
    {
        $datasetParameter = DatasetParameter::create($request->all());

        return (new DatasetParameterResource($datasetParameter))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(DatasetParameter $datasetParameter)
    {
        abort_if(Gate::denies('dataset_parameter_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new DatasetParameterResource($datasetParameter->load(['machine']));
    }

    public function update(UpdateDatasetParameterRequest $request, DatasetParameter $datasetParameter)
    {
        $datasetParameter->update($request->all());

        return (new DatasetParameterResource($datasetParameter))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(DatasetParameter $datasetParameter)
    {
        abort_if(Gate::denies('dataset_parameter_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $datasetParameter->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
