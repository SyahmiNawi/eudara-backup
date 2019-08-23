<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePenumpangTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('penumpang', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('permohonan_id')->unsigned()->nullable();
            $table->string('nama')->nullable();;
            $table->string('no_kp')->nullable();;
            $table->string('bangsa')->nullable();;
            $table->string('jantina')->nullable();;
            $table->string('berat')->nullable();;
            $table->timestamps();

            $table->foreign('permohonan_id')->references('id')->on('permohonan')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('penumpang');
    }
}
