<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTestPlanRequest;
use App\Http\Requests\UpdateTestPlanRequest;
use App\Http\Resources\Admin\TestPlanResource;
use App\Models\TestPlan;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TestPlanApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('test_plan_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new TestPlanResource(TestPlan::with(['production_plan'])->get());
    }

    public function store(StoreTestPlanRequest $request)
    {
        $testPlan = TestPlan::create($request->all());

        return (new TestPlanResource($testPlan))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(TestPlan $testPlan)
    {
        abort_if(Gate::denies('test_plan_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new TestPlanResource($testPlan->load(['production_plan']));
    }

    public function update(UpdateTestPlanRequest $request, TestPlan $testPlan)
    {
        $testPlan->update($request->all());

        return (new TestPlanResource($testPlan))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(TestPlan $testPlan)
    {
        abort_if(Gate::denies('test_plan_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testPlan->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
