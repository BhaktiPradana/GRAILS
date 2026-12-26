<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToDatasetParameterValuesTable extends Migration
{
    public function up()
    {
        Schema::table('dataset_parameter_values', function (Blueprint $table) {
            $table->unsignedBigInteger('dataset_parameter_id')->nullable();
            $table->foreign('dataset_parameter_id', 'dataset_parameter_fk_10175959')->references('id')->on('dataset_parameters');
        });
    }
}
