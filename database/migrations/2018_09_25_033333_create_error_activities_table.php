<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateErrorActivitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('error_activities', function (Blueprint $table) {
            $table->increments('id');
            $table->longText('error_message')->nullable();
            $table->integer('error_line')->nullable();
            $table->integer('error_code')->nullable();
            $table->string('error_file')->nullable();
            $table->longText('error_trace')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('error_activities');
    }
}
