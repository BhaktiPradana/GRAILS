<?php

namespace App\Http\Requests;

use App\Models\TestRunResult;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreTestRunResultRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('test_run_result_create');
    }

    public function rules()
    {
        return [
            'test_run_id' => [
                'required',
                'integer',
            ],
            'value' => [
                'string',
                'nullable',
            ],
        ];
    }
}
