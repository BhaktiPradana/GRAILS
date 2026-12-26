<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductionPlanRequest;
use App\Http\Requests\UpdateProductionPlanRequest;
use App\Http\Resources\Admin\ProductionPlanResource;
use App\Models\ProductionPlan;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProductionPlanApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('production_plan_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new ProductionPlanResource(ProductionPlan::all());
    }

    public function store(StoreProductionPlanRequest $request)
    {
        $productionPlan = ProductionPlan::create($request->all());

        return (new ProductionPlanResource($productionPlan))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(ProductionPlan $productionPlan)
    {
        abort_if(Gate::denies('production_plan_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new ProductionPlanResource($productionPlan);
    }

    public function update(UpdateProductionPlanRequest $request, ProductionPlan $productionPlan)
    {
        $productionPlan->update($request->all());

        return (new ProductionPlanResource($productionPlan))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(ProductionPlan $productionPlan)
    {
        abort_if(Gate::denies('production_plan_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $productionPlan->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
