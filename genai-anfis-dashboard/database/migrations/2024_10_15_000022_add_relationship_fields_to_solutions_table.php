<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToSolutionsTable extends Migration
{
    public function up()
    {
        Schema::table('solutions', function (Blueprint $table) {
            $table->unsignedBigInteger('failure_id')->nullable();
            $table->foreign('failure_id', 'failure_fk_10172684')->references('id')->on('failures');
        });
    }
}
