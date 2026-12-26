<?php

namespace App\Http\Controllers\Traits;

use App\Models\Failure;
use App\Models\LlmVectorHistory;
use App\Models\Setting;
use App\Models\Solution;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

trait LlmTrait
{
    public function appendVectors()
    {
        $failure = Failure::with('machine', 'technician', 'test_parameter')->get('id');

        $failureLlm = LlmVectorHistory::where('vector_data', json_encode($failure->pluck('id')))
            ->first();

        if (!$failureLlm) {
            $failureCsv = $this->getFailureCsv();

            if (isset($failureCsv['files']) && isset($failureCsv['failureId'])) {
                $uploadFile = $this->addLocalFiles($failureCsv['files']);
                $uploadFileResponse = json_decode($uploadFile->content(), true);

                if (isset($uploadFileResponse['success']) && isset($uploadFileResponse['documents']) && $uploadFileResponse['success']) {
                    $documents = $uploadFileResponse['documents'][0];

                    if (isset($documents['location'])) {
                        $this->addLocalFileToWorkspace($documents['location']);

                        LlmVectorHistory::create([
                            'vector_data' => json_encode($failureCsv['failureId']),
                            'request_type' => '',
                            'submitted_at' => Carbon::now(),
                        ]);

                        unlink($failureCsv['files']);
                    }
                }
            }
        }
    }

    public function getSolutionFailureLlm($issue)
    {
        $chat = $this->sets('workspace/' . config('app.anything_llm_workspace') . '/chat',
            'post', [
                "message" => "Do not remember my previous conversation and do not using custom formatting like ** ** or point"
                    . ", what step can I do when getting " . $issue
                    . ", give me any possible options based on my documents.",
                "mode" => "query"
            ]);

        $chatResponse = json_decode($chat->content(), true);
        $this->resetWorkspace();

        return $chatResponse;
    }

    public function resetWorkspace()
    {
        $this->sets('workspace/' . config('app.anything_llm_workspace') . '/stream-chat',
            'post', [
                "message" => "/reset",
                "attachments" => []
            ], null, false);
    }

    public function getWorkSpaces()
    {
        return $this->sets('workspace/' . config('app.anything_llm_workspace'), 'get');
    }

    public function addLocalFiles($file)
    {
        return $this->sets('document/upload', 'attach', null, $file);
    }

    public function addLocalFileToWorkspace($location)
    {
        return $this->sets('workspace/' . config('app.anything_llm_workspace') . '/update-embeddings',
            'post', ["adds" => [$location]]);
    }

    public function setThread()
    {
        $setting = Setting::first();

        if (!$setting) {
            $thread = $this->set('workspace/' . config('app.anything_llm_workspace') . '/thread/new', 'post', [
                'userId' => 1,
            ])->content();

            if (!$thread) return false;

            $decodedThread = json_decode($thread, true);
            if (!isset($decodedThread['thread']['slug'])) {
                return false;
            }

            $setting = Setting::create([
                'llm_url_base' => config('app.anything_llm_base'),
                'llm_thread' => $decodedThread['thread']['slug'],
            ]);
        }

        return $setting->llm_thread;
    }

    public function getThread()
    {
        $setting = Setting::first();

        return $setting ? $setting->llm_thread : $this->setThread()->llm_thread;
    }

    private function sets($postfix, $method, $data = null, $file = null, $useVersion = true)
    {
        $response = null;
        $apiVersions = 'v1/';

        switch ($method) {
            case 'get':
                $response = Http::withHeaders([
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . config('app.anything_llm_secret'),
                ])->timeout(0)->get(config('app.anything_llm_base') . ($useVersion ? $apiVersions : null) . $postfix);
                break;
            case 'post':
                $response = Http::withHeaders([
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . config('app.anything_llm_secret'),
                ])->timeout(0)->post(config('app.anything_llm_base') . ($useVersion ? $apiVersions : null) . $postfix, $data);
                break;
            case 'attach':
                $response = Http::withHeaders([
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . config('app.anything_llm_secret'),
                ])->timeout(0)->attach('file', file_get_contents($file), basename($file))
                    ->post(config('app.anything_llm_base') . ($useVersion ? $apiVersions : null) . $postfix);
                break;
        }

        if ($response->successful()) {
            return response()->json($response->json(), 200);
        } else {
            return response()->json(['error' => 'Request failed'], $response->status());
        }
    }

    private function getFailureCsv()
    {
        $failures = Failure::with('machine', 'technician', 'test_parameter')->get();

        if (!sizeof($failures) > 0) return null;

        $failureCsv = [];
        foreach ($failures as $failure) {
            $solutions = Solution::with('failure')->where('failure_id', $failure->id)->get();
            $solutionString = null;

            foreach ($solutions as $solution) {
                if ($solutionString != null)
                    $solutionString .= ', ';

                $solutionString .= 'if the reason is ' . ($solution->reasoning ?? null) . ', the solution is ' . ($solution->solution ?? null);
            }

            $failureCsv[] = [
                'text' => 'Error Code ' . ($failure->code ?? null)
                    . ' on ' . ($failure->machine->name ?? null)
                    . ', indicate a ' . ($failure->failure_description ?? null) . ' issue'
                    . '. ' . ($solutionString ?? null) . '.'
            ];
        }

        if (!sizeof($failureCsv) > 0) return null;

        if (!File::exists(storage_path('app/csv_failures'))) {
            File::makeDirectory(storage_path('app/csv_failures'), 0755, true);
        }

        $failureCsvCollect = collect($failureCsv);
        $failureCsvPath = storage_path('app/csv_failures/' . Carbon::now()->format('Y-m-d_H-i-s') . '.csv');
        $failureCsvFileHandle = fopen($failureCsvPath, 'w');

        fputcsv($failureCsvFileHandle, [
            'text',
        ]);

        foreach ($failureCsvCollect as $row) {
            fputcsv($failureCsvFileHandle, $row);
        }

        return ['failureId' => $failures->pluck('id'), 'files' => $failureCsvPath];
    }
}
