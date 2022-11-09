<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReadinessAircraftHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('readiness_aircraft_history', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('readiness_history_id')->unsigned()->nullable();
            $table->integer('pesawat_id')->unsigned()->nullable();
            $table->string('lokasi_terkini')->nullable();
            $table->integer('komander_id')->unsigned()->nullable();
            $table->integer('pilot_id')->unsigned()->nullable();
            $table->integer('engineer_id')->unsigned()->nullable();
            $table->integer('aqm1_id')->unsigned()->nullable();
            $table->integer('aqm2_id')->unsigned()->nullable();
            $table->integer('ketua_paskub_id')->unsigned()->nullable();
            $table->integer('paskub1_id')->unsigned()->nullable();
            $table->integer('paskub2_id')->unsigned()->nullable();
            $table->integer('paskub3_id')->unsigned()->nullable();
            $table->integer('paskub4_id')->unsigned()->nullable();
            $table->timestamps();

            $table->foreign('readiness_history_id')->references('id')->on('readiness_history')->onDelete('set null');
            $table->foreign('pesawat_id')->references('id')->on('pesawat')->onDelete('set null');
            $table->foreign('komander_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('pilot_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('engineer_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('aqm1_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('aqm2_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('ketua_paskub_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('paskub1_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('paskub2_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('paskub3_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('paskub4_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('readiness_aircraft_history');
    }
}
