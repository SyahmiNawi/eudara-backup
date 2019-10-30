<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePeralatanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peralatan', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('laporan_darat_id')->unsigned()->nullable();;
            $table->string('peralatan')->nullable();
            $table->integer('kuantiti')->nullable();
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
        Schema::dropIfExists('peralatan');
    }
}
