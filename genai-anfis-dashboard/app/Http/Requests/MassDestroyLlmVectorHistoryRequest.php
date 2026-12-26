<?php

namespace App\Http\Requests;

use App\Models\LlmVectorHistory;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyLlmVectorHistoryRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('llm_vector_history_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:llm_vector_histories,id',
        ];
    }
}
