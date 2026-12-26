<?php

namespace App\Http\Requests;

use App\Models\Failure;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreFailureRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('failure_create');
    }

    public function rules()
    {
        return [
            'code' => [
                'string',
                'required',
            ],
            'machine_id' => [
                'required',
                'integer',
            ],
            'failure_type' => [
                'string',
                'nullable',
            ],
        ];
    }
}
