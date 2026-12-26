<?php

namespace App\Http\Requests;

use App\Models\ProductionPlan;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreProductionPlanRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('production_plan_create');
    }

    public function rules()
    {
        return [
            'product_name' => [
                'string',
                'required',
            ],
            'quantity_plan' => [
                'string',
                'nullable',
            ],
            'quantity_expected' => [
                'string',
                'nullable',
            ],
        ];
    }
}
