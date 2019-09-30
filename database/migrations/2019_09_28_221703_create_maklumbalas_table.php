<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaklumbalasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maklumbalas', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('permohonan_id')->unsigned()->nullable();
            $table->string('pekerjaan')->nullable();
            $table->string('tahap_pekerjaan')->nullable();
            $table->string('responden')->nullable();
            $table->string('jantina')->nullable();
            $table->string('umur')->nullable();
            $table->string('bangsa')->nullable();
            $table->string('tempat_tinggal')->nullable();
            $table->string('jenis_tugasan')->nullable();
            $table->string('ketepatan')->nullable();
            $table->string('taklimat')->nullable();
            $table->string('hospitaliti')->nullable();
            $table->string('kepantasan')->nullable();
            $table->string('keberanian')->nullable();
            $table->string('peralatan')->nullable();
            $table->string('keselamatan')->nullable();
            $table->longText('cadangan')->nullable();
            $table->string('tempat_bertugas')->nullable();
            $table->string('gred')->nullable();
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
        Schema::dropIfExists('maklumbalas');
    }
}
