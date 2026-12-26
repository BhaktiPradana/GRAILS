<?php

namespace App\Http\Requests;

use App\Models\TestParameter;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreTestParameterRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('test_parameter_create');
    }

    public function rules()
    {
        return [
            'name' => [
                'string',
                'required',
            ],
            'type' => [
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
            'machine_id' => [
                'required',
                'integer',
            ],
        ];
    }
}
