<?php

namespace App\Http\Requests;

use App\Models\LlmResponse;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyLlmResponseRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('llm_response_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:llm_responses,id',
        ];
    }
}
