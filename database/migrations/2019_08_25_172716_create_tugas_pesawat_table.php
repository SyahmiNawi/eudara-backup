<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTugasPesawatTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tugas_pesawat', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('penugasan_pesawat_id')->unsigned()->nullable();
            $table->integer('pesawat_id')->unsigned()->nullable();
            $table->integer('rujukan_pegawai_id')->unsigned()->nullable();
            $table->timestamps();

            $table->foreign('penugasan_pesawat_id')->references('id')->on('penugasan_pesawat')->onDelete('cascade');
            $table->foreign('pesawat_id')->references('id')->on('penugasan_pesawat')->onDelete('set null');
            $table->foreign('rujukan_pegawai_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tugas_pesawat');
    }
}
