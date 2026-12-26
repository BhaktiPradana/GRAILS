<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFailureRequest;
use App\Http\Requests\UpdateFailureRequest;
use App\Http\Resources\Admin\FailureResource;
use App\Models\Failure;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class FailureApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('failure_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new FailureResource(Failure::with(['machine', 'technician', 'test_parameter'])->get());
    }

    public function store(StoreFailureRequest $request)
    {
        $failure = Failure::create($request->all());

        return (new FailureResource($failure))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Failure $failure)
    {
        abort_if(Gate::denies('failure_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new FailureResource($failure->load(['machine', 'technician', 'test_parameter']));
    }

    public function update(UpdateFailureRequest $request, Failure $failure)
    {
        $failure->update($request->all());

        return (new FailureResource($failure))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(Failure $failure)
    {
        abort_if(Gate::denies('failure_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $failure->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
