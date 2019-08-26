<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCatatanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('catatan', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('penugasan_pesawat_id')->unsigned()->nullable();
            $table->longText('catatan')->nullable();
            $table->string('maklumat_kpd')->nullable();
            $table->string('penerima')->nullable();
            $table->string('kwt')->nullable();
            $table->string('diberitahu')->nullable();
            $table->timestamps();

            $table->foreign('penugasan_pesawat_id')->references('id')->on('penugasan_pesawat')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('catatan');
    }
}
