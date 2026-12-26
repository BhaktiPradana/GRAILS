<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToTestRunsTable extends Migration
{
    public function up()
    {
        Schema::table('test_runs', function (Blueprint $table) {
            $table->unsignedBigInteger('test_plan_id')->nullable();
            $table->foreign('test_plan_id', 'test_plan_fk_10175889')->references('id')->on('test_plans');
        });
    }
}
