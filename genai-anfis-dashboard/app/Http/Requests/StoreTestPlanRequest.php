<?php

namespace App\Http\Requests;

use App\Models\TestPlan;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreTestPlanRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('test_plan_create');
    }

    public function rules()
    {
        return [
            'name' => [
                'string',
                'required',
            ],
            'group' => [
                'string',
                'nullable',
            ],
            'version' => [
                'string',
                'nullable',
            ],
            'production_plan_id' => [
                'required',
                'integer',
            ],
        ];
    }
}
