<?php

namespace App\Http\Requests;

use App\Models\DatasetParameterValue;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreDatasetParameterValueRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('dataset_parameter_value_create');
    }

    public function rules()
    {
        return [
            'dataset_parameter_id' => [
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
