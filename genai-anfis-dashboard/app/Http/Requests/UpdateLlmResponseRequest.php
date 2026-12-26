<?php

namespace App\Http\Requests;

use App\Models\LlmResponse;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateLlmResponseRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('llm_response_edit');
    }

    public function rules()
    {
        return [
            'responses' => [
                'string',
                'required',
            ],
            'failure_id' => [
                'required',
                'integer',
            ],
        ];
    }
}
