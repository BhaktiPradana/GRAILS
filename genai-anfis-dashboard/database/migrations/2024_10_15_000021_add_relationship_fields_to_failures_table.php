<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToFailuresTable extends Migration
{
    public function up()
    {
        Schema::table('failures', function (Blueprint $table) {
            $table->unsignedBigInteger('machine_id')->nullable();
            $table->foreign('machine_id', 'machine_fk_10172676')->references('id')->on('machines');
            $table->unsignedBigInteger('technician_id')->nullable();
            $table->foreign('technician_id', 'technician_fk_10172679')->references('id')->on('technicians');
            $table->unsignedBigInteger('test_parameter_id')->nullable();
            $table->foreign('test_parameter_id', 'test_parameter_fk_10175852')->references('id')->on('test_parameters');
        });
    }
}
