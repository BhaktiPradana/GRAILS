<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLlmVectorHistoriesTable extends Migration
{
    public function up()
    {
        Schema::create('llm_vector_histories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->longText('vector_data');
            $table->string('request_type')->nullable();
            $table->datetime('submitted_at');
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
