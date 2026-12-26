<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLlmResponsesTable extends Migration
{
    public function up()
    {
        Schema::create('llm_responses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('responses');
            $table->longText('additional_info')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
