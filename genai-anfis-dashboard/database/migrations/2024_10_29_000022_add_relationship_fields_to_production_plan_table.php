<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToProductionPlanTable extends Migration
{
    public function up()
    {
        Schema::table('production_plans', function (Blueprint $table) {
            $table->unsignedBigInteger('machine_id')->nullable();
            $table->foreign('machine_id', 'machine_fk_10172677')->references('id')->on('machines');
        });
    }
}
