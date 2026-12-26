<?php

Route::group(['prefix' => 'v1', 'as' => 'api.', 'namespace' => 'Api\V1\Admin', 'middleware' => ['auth:sanctum']], function () {

    Route::apiResource('technicians', 'TechnicianApiController');

    Route::apiResource('machines', 'MachineApiController');

    Route::apiResource('failures', 'FailureApiController');

    Route::apiResource('solutions', 'SolutionApiController');

    Route::apiResource('llm-vector-histories', 'LlmVectorHistoryApiController');

    Route::apiResource('llm-responses', 'LlmResponsesApiController');

    Route::apiResource('settings', 'SettingsApiController');

    Route::apiResource('test-parameters', 'TestParametersApiController');

    Route::apiResource('production-plans', 'ProductionPlanApiController');

    Route::apiResource('test-plans', 'TestPlanApiController');

    Route::apiResource('test-runs', 'TestRunApiController');

    Route::apiResource('test-run-results', 'TestRunResultApiController');

    Route::apiResource('dataset-parameters', 'DatasetParametersApiController');

    Route::apiResource('dataset-parameter-values', 'DatasetParameterValueApiController');
});
