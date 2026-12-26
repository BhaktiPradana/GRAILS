<?php

namespace App\Http\Controllers\Expose;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\AnfisTrait;
use App\Models\DatasetParameter;
use App\Models\DatasetParameterValue;

class DatasetsController extends Controller
{
    use AnfisTrait;

    public function index()
    {
        return response()->json($this->datasets());
    }
}
