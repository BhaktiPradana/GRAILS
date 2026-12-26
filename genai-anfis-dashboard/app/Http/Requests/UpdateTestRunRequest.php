<?php

namespace App\Http\Requests;

use App\Models\TestRun;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateTestRunRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('test_run_edit');
    }

    public function rules()
    {
        return [
            'test_run_code' => [
                'string',
                'required',
            ],
            'test_run_type' => [
                'string',
                'nullable',
            ],
            'process_class' => [
                'string',
                'nullable',
            ],
            'date_time' => [
                'string',
                'nullable',
            ],
            'test_plan_id' => [
                'required',
                'integer',
            ],
            'station' => [
                'string',
                'nullable',
            ],
            'order' => [
                'string',
                'nullable',
            ],
            'material' => [
                'string',
                'nullable',
            ],
        ];
    }
}
