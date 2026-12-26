<?php

namespace App\Http\Requests;

use App\Models\LlmVectorHistory;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreLlmVectorHistoryRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('llm_vector_history_create');
    }

    public function rules()
    {
        return [
            'vector_data' => [
                'string',
                'required',
            ],
            'request_type' => [
                'string',
                'nullable',
            ],
            'submitted_at' => [
                'required',
                'date_format:' . config('panel.date_format') . ' ' . config('panel.time_format'),
            ],
        ];
    }
}
