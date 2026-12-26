<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFailuresTable extends Migration
{
    public function up()
    {
        Schema::create('failures', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->string('failure_type')->nullable();
            $table->longText('failure_description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
