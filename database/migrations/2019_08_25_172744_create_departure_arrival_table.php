<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDepartureArrivalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('departure_arrival', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('penugasan_pesawat_id')->unsigned()->nullable();
            $table->string('tarikh')->nullable();
            $table->string('departure_do')->nullable();
            $table->string('departure_dc')->nullable();
            $table->string('departure_lokasi')->nullable();
            $table->string('departure_pax')->nullable();
            $table->string('arrival_do')->nullable();
            $table->string('arrival_dc')->nullable();
            $table->string('arrival_lokasi')->nullable();
            $table->string('arrival_pax')->nullable();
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
        Schema::dropIfExists('departure_arrival');
    }
}
