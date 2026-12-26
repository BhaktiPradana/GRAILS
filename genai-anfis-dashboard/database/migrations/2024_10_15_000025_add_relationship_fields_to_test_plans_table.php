<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToTestPlansTable extends Migration
{
    public function up()
    {
        Schema::table('test_plans', function (Blueprint $table) {
            $table->unsignedBigInteger('production_plan_id')->nullable();
            $table->foreign('production_plan_id', 'production_plan_fk_10175871')->references('id')->on('production_plans');
        });
    }
}
