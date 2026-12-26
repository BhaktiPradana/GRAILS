<?php

namespace App\Http\Requests;

use App\Models\TestPlan;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyTestPlanRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('test_plan_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:test_plans,id',
        ];
    }
}
