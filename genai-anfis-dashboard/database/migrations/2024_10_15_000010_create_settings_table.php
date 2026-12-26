<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettingsTable extends Migration
{
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('llm_url_base')->nullable();
            $table->string('llm_thread')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
