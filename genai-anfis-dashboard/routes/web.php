<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');
Route::get('/home', function () {
    if (session('status')) {
        return redirect()->route('admin.home')->with('status', session('status'));
    }

    return redirect()->route('admin.home');
});

Auth::routes(['register' => false]);

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'namespace' => 'Admin', 'middleware' => ['auth']], function () {
    Route::get('/', 'HomeController@index')->name('home');
    Route::get('/get-llm-response/{testParameterId}', 'HomeController@getLlmResponse')->name('home.getLlmResponse');
    Route::get('/get-summary-chart', 'HomeController@getSummaryChart')->name('home.getSummaryChart');
    Route::post('/get-anfis', 'HomeController@getAnfis')->name('home.getAnfis');
    Route::post('/sync-anfis', 'HomeController@syncAnfis')->name('home.syncAnfis');

    Route::delete('permissions/destroy', 'PermissionsController@massDestroy')->name('permissions.massDestroy');
    Route::resource('permissions', 'PermissionsController');

    Route::delete('roles/destroy', 'RolesController@massDestroy')->name('roles.massDestroy');
    Route::resource('roles', 'RolesController');

    Route::delete('users/destroy', 'UsersController@massDestroy')->name('users.massDestroy');
    Route::resource('users', 'UsersController');

    Route::delete('technicians/destroy', 'TechnicianController@massDestroy')->name('technicians.massDestroy');
    Route::post('technicians/parse-csv-import', 'TechnicianController@parseCsvImport')->name('technicians.parseCsvImport');
    Route::post('technicians/process-csv-import', 'TechnicianController@processCsvImport')->name('technicians.processCsvImport');
    Route::resource('technicians', 'TechnicianController');

    Route::delete('machines/destroy', 'MachineController@massDestroy')->name('machines.massDestroy');
    Route::post('machines/parse-csv-import', 'MachineController@parseCsvImport')->name('machines.parseCsvImport');
    Route::post('machines/process-csv-import', 'MachineController@processCsvImport')->name('machines.processCsvImport');
    Route::resource('machines', 'MachineController');

    Route::delete('failures/destroy', 'FailureController@massDestroy')->name('failures.massDestroy');
    Route::post('failures/parse-csv-import', 'FailureController@parseCsvImport')->name('failures.parseCsvImport');
    Route::post('failures/process-csv-import', 'FailureController@processCsvImport')->name('failures.processCsvImport');
    Route::resource('failures', 'FailureController');

    Route::delete('solutions/destroy', 'SolutionController@massDestroy')->name('solutions.massDestroy');
    Route::post('solutions/parse-csv-import', 'SolutionController@parseCsvImport')->name('solutions.parseCsvImport');
    Route::post('solutions/process-csv-import', 'SolutionController@processCsvImport')->name('solutions.processCsvImport');
    Route::resource('solutions', 'SolutionController');

    Route::delete('llm-vector-histories/destroy', 'LlmVectorHistoryController@massDestroy')->name('llm-vector-histories.massDestroy');
    Route::resource('llm-vector-histories', 'LlmVectorHistoryController');

    Route::delete('llm-responses/destroy', 'LlmResponsesController@massDestroy')->name('llm-responses.massDestroy');
    Route::resource('llm-responses', 'LlmResponsesController');

    Route::delete('settings/destroy', 'SettingsController@massDestroy')->name('settings.massDestroy');
    Route::post('settings/import-data', 'SettingsController@importData')->name('settings.importData');
    Route::resource('settings', 'SettingsController');

    Route::delete('test-parameters/destroy', 'TestParametersController@massDestroy')->name('test-parameters.massDestroy');
    Route::post('test-parameters/parse-csv-import', 'TestParametersController@parseCsvImport')->name('test-parameters.parseCsvImport');
    Route::post('test-parameters/process-csv-import', 'TestParametersController@processCsvImport')->name('test-parameters.processCsvImport');
    Route::resource('test-parameters', 'TestParametersController');

    Route::delete('production-plans/destroy', 'ProductionPlanController@massDestroy')->name('production-plans.massDestroy');
    Route::resource('production-plans', 'ProductionPlanController');

    Route::delete('test-plans/destroy', 'TestPlanController@massDestroy')->name('test-plans.massDestroy');
    Route::post('test-plans/parse-csv-import', 'TestPlanController@parseCsvImport')->name('test-plans.parseCsvImport');
    Route::post('test-plans/process-csv-import', 'TestPlanController@processCsvImport')->name('test-plans.processCsvImport');
    Route::resource('test-plans', 'TestPlanController');

    Route::delete('test-runs/destroy', 'TestRunController@massDestroy')->name('test-runs.massDestroy');
    Route::post('test-runs/parse-csv-import', 'TestRunController@parseCsvImport')->name('test-runs.parseCsvImport');
    Route::post('test-runs/process-csv-import', 'TestRunController@processCsvImport')->name('test-runs.processCsvImport');
    Route::resource('test-runs', 'TestRunController');

    Route::delete('test-run-results/destroy', 'TestRunResultController@massDestroy')->name('test-run-results.massDestroy');
    Route::post('test-run-results/parse-csv-import', 'TestRunResultController@parseCsvImport')->name('test-run-results.parseCsvImport');
    Route::post('test-run-results/process-csv-import', 'TestRunResultController@processCsvImport')->name('test-run-results.processCsvImport');
    Route::resource('test-run-results', 'TestRunResultController');

    Route::delete('dataset-parameters/destroy', 'DatasetParametersController@massDestroy')->name('dataset-parameters.massDestroy');
    Route::post('dataset-parameters/parse-csv-import', 'DatasetParametersController@parseCsvImport')->name('dataset-parameters.parseCsvImport');
    Route::post('dataset-parameters/process-csv-import', 'DatasetParametersController@processCsvImport')->name('dataset-parameters.processCsvImport');
    Route::resource('dataset-parameters', 'DatasetParametersController');

    Route::delete('dataset-parameter-values/destroy', 'DatasetParameterValueController@massDestroy')->name('dataset-parameter-values.massDestroy');
    Route::post('dataset-parameter-values/parse-csv-import', 'DatasetParameterValueController@parseCsvImport')->name('dataset-parameter-values.parseCsvImport');
    Route::post('dataset-parameter-values/process-csv-import', 'DatasetParameterValueController@processCsvImport')->name('dataset-parameter-values.processCsvImport');
    Route::resource('dataset-parameter-values', 'DatasetParameterValueController');
});
Route::group(['prefix' => 'profile', 'as' => 'profile.', 'namespace' => 'Auth', 'middleware' => ['auth']], function () {

    if (file_exists(app_path('Http/Controllers/Auth/ChangePasswordController.php'))) {
        Route::get('password', 'ChangePasswordController@edit')->name('password.edit');
        Route::post('password', 'ChangePasswordController@update')->name('password.update');
        Route::post('profile', 'ChangePasswordController@updateProfile')->name('password.updateProfile');
        Route::post('profile/destroy', 'ChangePasswordController@destroy')->name('password.destroyProfile');
    }
});

Route::group(['prefix' => 'expose', 'as' => 'expose.', 'namespace' => 'Expose'], function () {
    Route::get('datasets', 'DatasetsController@index')->name('datasets.index');
});

