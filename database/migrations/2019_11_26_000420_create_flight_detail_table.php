<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFlightDetailTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('flight_detail', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('laporan_udara_id')->nullable()->unsigned();
            $table->string('actual_date')->nullable();
            $table->string('actual_time')->nullable();
            $table->integer('flight_time')->nullable();
            $table->string('route')->nullable();
            $table->string('pax')->nullable();
            $table->string('freight_detail')->nullable();
            $table->timestamps();

            $table->foreign('laporan_udara_id')->references('id')->on('laporan_udara')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('flight_detail');
    }
}
