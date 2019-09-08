<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAnakKapalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('anak_kapal', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('mission_brief_id')->unsigned()->nullable();
            $table->integer('crew_id')->unsigned()->nullable();
            $table->string('catatan')->nullable();
            $table->timestamps();

            $table->foreign('mission_brief_id')->references('id')->on('mission_brief')->onDelete('cascade');
            $table->foreign('crew_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('anak_kapal');
    }
}
