<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTestRunsTable extends Migration
{
    public function up()
    {
        Schema::create('test_runs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('test_run_code');
            $table->string('test_run_type')->nullable();
            $table->string('process_class')->nullable();
            $table->string('date_time')->nullable();
            $table->string('result')->nullable();
            $table->string('station')->nullable();
            $table->string('order')->nullable();
            $table->string('material')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
