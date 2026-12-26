<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDatasetParametersTable extends Migration
{
    public function up()
    {
        Schema::create('dataset_parameters', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('type')->nullable();
            $table->string('min_value');
            $table->string('max_value')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
