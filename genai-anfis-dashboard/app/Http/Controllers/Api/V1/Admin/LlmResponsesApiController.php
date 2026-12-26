<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLlmResponseRequest;
use App\Http\Requests\UpdateLlmResponseRequest;
use App\Http\Resources\Admin\LlmResponseResource;
use App\Models\LlmResponse;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LlmResponsesApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('llm_response_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new LlmResponseResource(LlmResponse::with(['failure'])->get());
    }

    public function store(StoreLlmResponseRequest $request)
    {
        $llmResponse = LlmResponse::create($request->all());

        return (new LlmResponseResource($llmResponse))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(LlmResponse $llmResponse)
    {
        abort_if(Gate::denies('llm_response_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new LlmResponseResource($llmResponse->load(['failure']));
    }

    public function update(UpdateLlmResponseRequest $request, LlmResponse $llmResponse)
    {
        $llmResponse->update($request->all());

        return (new LlmResponseResource($llmResponse))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(LlmResponse $llmResponse)
    {
        abort_if(Gate::denies('llm_response_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $llmResponse->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
