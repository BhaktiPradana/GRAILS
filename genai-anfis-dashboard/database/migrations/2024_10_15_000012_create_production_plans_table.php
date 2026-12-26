<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductionPlansTable extends Migration
{
    public function up()
    {
        Schema::create('production_plans', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('product_name');
            $table->string('quantity_plan')->nullable();
            $table->string('quantity_expected')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
