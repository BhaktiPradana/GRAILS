<?php

namespace App\Http\Requests;

use App\Models\DatasetParameter;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyDatasetParameterRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('dataset_parameter_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:dataset_parameters,id',
        ];
    }
}
