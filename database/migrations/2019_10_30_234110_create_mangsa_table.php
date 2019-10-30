<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMangsaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mangsa', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('laporan_darat_id')->unsigned()->nullable();;
            $table->string('nama')->nullable();
            $table->string('jantina')->nullable();
            $table->integer('umur')->nullable();
            $table->longText('catatan')->nullable();
            $table->timestamps();

            $table->foreign('laporan_darat_id')->references('id')->on('laporan_darat')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mangsa');
    }
}
