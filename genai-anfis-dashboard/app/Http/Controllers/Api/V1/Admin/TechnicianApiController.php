<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTechnicianRequest;
use App\Http\Requests\UpdateTechnicianRequest;
use App\Http\Resources\Admin\TechnicianResource;
use App\Models\Technician;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TechnicianApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('technician_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new TechnicianResource(Technician::with(['user'])->get());
    }

    public function store(StoreTechnicianRequest $request)
    {
        $technician = Technician::create($request->all());

        return (new TechnicianResource($technician))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Technician $technician)
    {
        abort_if(Gate::denies('technician_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new TechnicianResource($technician->load(['user']));
    }

    public function update(UpdateTechnicianRequest $request, Technician $technician)
    {
        $technician->update($request->all());

        return (new TechnicianResource($technician))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(Technician $technician)
    {
        abort_if(Gate::denies('technician_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $technician->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
