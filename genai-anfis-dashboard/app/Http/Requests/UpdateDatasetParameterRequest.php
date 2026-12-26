<?php

namespace App\Http\Requests;

use App\Models\DatasetParameter;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateDatasetParameterRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('dataset_parameter_edit');
    }

    public function rules()
    {
        return [
            'name' => [
                'string',
                'required',
            ],
            'min_value' => [
                'string',
                'required',
            ],
            'max_value' => [
                'string',
                'nullable',
            ],
        ];
    }
}
