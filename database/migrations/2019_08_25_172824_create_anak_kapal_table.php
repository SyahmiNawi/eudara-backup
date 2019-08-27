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
            $table->integer('penugasan_pesawat_id')->unsigned()->nullable();
            $table->integer('crew_id')->unsigned()->nullable();
            $table->string('catatan')->nullable();
            $table->timestamps();

            $table->foreign('penugasan_pesawat_id')->references('id')->on('penugasan_pesawat')->onDelete('cascade');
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
