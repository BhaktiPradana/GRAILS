<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLlmVectorHistoryRequest;
use App\Http\Requests\UpdateLlmVectorHistoryRequest;
use App\Http\Resources\Admin\LlmVectorHistoryResource;
use App\Models\LlmVectorHistory;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LlmVectorHistoryApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('llm_vector_history_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new LlmVectorHistoryResource(LlmVectorHistory::all());
    }

    public function store(StoreLlmVectorHistoryRequest $request)
    {
        $llmVectorHistory = LlmVectorHistory::create($request->all());

        return (new LlmVectorHistoryResource($llmVectorHistory))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(LlmVectorHistory $llmVectorHistory)
    {
        abort_if(Gate::denies('llm_vector_history_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new LlmVectorHistoryResource($llmVectorHistory);
    }

    public function update(UpdateLlmVectorHistoryRequest $request, LlmVectorHistory $llmVectorHistory)
    {
        $llmVectorHistory->update($request->all());

        return (new LlmVectorHistoryResource($llmVectorHistory))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(LlmVectorHistory $llmVectorHistory)
    {
        abort_if(Gate::denies('llm_vector_history_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $llmVectorHistory->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
