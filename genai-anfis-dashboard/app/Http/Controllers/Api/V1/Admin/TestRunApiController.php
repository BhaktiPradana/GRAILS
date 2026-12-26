<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTestRunRequest;
use App\Http\Requests\UpdateTestRunRequest;
use App\Http\Resources\Admin\TestRunResource;
use App\Models\TestRun;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TestRunApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('test_run_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new TestRunResource(TestRun::with(['test_plan'])->get());
    }

    public function store(StoreTestRunRequest $request)
    {
        $testRun = TestRun::create($request->all());

        return (new TestRunResource($testRun))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(TestRun $testRun)
    {
        abort_if(Gate::denies('test_run_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new TestRunResource($testRun->load(['test_plan']));
    }

    public function update(UpdateTestRunRequest $request, TestRun $testRun)
    {
        $testRun->update($request->all());

        return (new TestRunResource($testRun))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(TestRun $testRun)
    {
        abort_if(Gate::denies('test_run_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testRun->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
