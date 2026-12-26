<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTestParameterRequest;
use App\Http\Requests\UpdateTestParameterRequest;
use App\Http\Resources\Admin\TestParameterResource;
use App\Models\TestParameter;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TestParametersApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('test_parameter_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new TestParameterResource(TestParameter::with(['machine'])->get());
    }

    public function store(StoreTestParameterRequest $request)
    {
        $testParameter = TestParameter::create($request->all());

        return (new TestParameterResource($testParameter))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(TestParameter $testParameter)
    {
        abort_if(Gate::denies('test_parameter_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new TestParameterResource($testParameter->load(['machine']));
    }

    public function update(UpdateTestParameterRequest $request, TestParameter $testParameter)
    {
        $testParameter->update($request->all());

        return (new TestParameterResource($testParameter))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(TestParameter $testParameter)
    {
        abort_if(Gate::denies('test_parameter_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testParameter->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
