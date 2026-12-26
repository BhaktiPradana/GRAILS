<?php

namespace App\Http\Controllers\Traits;

use App\Models\DatasetParameter;
use App\Models\DatasetParameterValue;
use Illuminate\Support\Facades\Http;

trait AnfisTrait
{

    public function prepare()
    {
        $prepare = $this->apis('prepare',
            'post', [
                'source' => $this->datasets(),
                'source_type' => 'api'
            ]);

        return json_decode($prepare->content(), true);
    }

    public function predict($type, $data)
    {
        $predict = $type == 'forward'
            ? $this->apis('predict', 'post', $data)
            : $this->apis('predict-inverse', 'post', $data);

        return json_decode($predict->content(), true);
    }

    public function datasets()
    {
        $datasetParameters = DatasetParameter::with('machine')
            ->get();

        $responseHeader = null;
        $responseValue = [];

        if ($datasetParameters->count() > 0) {
            $responseHeader = $datasetParameters->pluck('name')->toArray();
            foreach ($datasetParameters as $datasetParameter) {
                $datasetParameterValue = DatasetParameterValue::with('dataset_parameter')
                    ->where('dataset_parameter_id', $datasetParameter->id)
                    ->pluck('value')
                    ->toArray();

                $responseValue[] = $datasetParameterValue;
            }
        }

        $responseValue = array_map(null, ...$responseValue);

        array_unshift($responseValue, $responseHeader);

        return $responseValue;
    }

    private function apis($postfix, $method, $data = null)
    {
        $response = null;

        switch ($method) {
            case 'get':
                $response = Http::withHeaders([
                    'Accept' => 'application/json',
                ])->timeout(0)->get(config('app.anfis_service_base') . $postfix);
                break;
            case 'post':
                $response = Http::withHeaders([
                    'Accept' => 'application/json',
                ])->timeout(0)->post(config('app.anfis_service_base') . $postfix, $data);
                break;
        }

        if ($response->successful()) {
            return response()->json($response->json(), 200);
        } else {
            return response()->json($response->json(), $response->status());
        }
    }
}
