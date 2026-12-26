<?php

namespace App\Http\Requests;

use App\Models\DatasetParameter;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreDatasetParameterRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('dataset_parameter_create');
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
