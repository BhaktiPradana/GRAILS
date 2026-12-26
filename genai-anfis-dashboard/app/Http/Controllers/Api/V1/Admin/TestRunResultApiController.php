<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTestRunResultRequest;
use App\Http\Requests\UpdateTestRunResultRequest;
use App\Http\Resources\Admin\TestRunResultResource;
use App\Models\TestRunResult;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TestRunResultApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('test_run_result_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new TestRunResultResource(TestRunResult::with(['test_run', 'test_parameters'])->get());
    }

    public function store(StoreTestRunResultRequest $request)
    {
        $testRunResult = TestRunResult::create($request->all());

        return (new TestRunResultResource($testRunResult))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(TestRunResult $testRunResult)
    {
        abort_if(Gate::denies('test_run_result_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new TestRunResultResource($testRunResult->load(['test_run', 'test_parameters']));
    }

    public function update(UpdateTestRunResultRequest $request, TestRunResult $testRunResult)
    {
        $testRunResult->update($request->all());

        return (new TestRunResultResource($testRunResult))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(TestRunResult $testRunResult)
    {
        abort_if(Gate::denies('test_run_result_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testRunResult->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
