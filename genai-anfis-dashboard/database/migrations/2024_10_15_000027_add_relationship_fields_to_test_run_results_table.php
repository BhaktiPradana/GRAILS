<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToTestRunResultsTable extends Migration
{
    public function up()
    {
        Schema::table('test_run_results', function (Blueprint $table) {
            $table->unsignedBigInteger('test_run_id')->nullable();
            $table->foreign('test_run_id', 'test_run_fk_10175897')->references('id')->on('test_runs');
            $table->unsignedBigInteger('test_parameters_id')->nullable();
            $table->foreign('test_parameters_id', 'test_parameters_fk_10175898')->references('id')->on('test_parameters');
        });
    }
}
