<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReadinessHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('readiness_history', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('date')->nullable();
            $table->bigInteger('readiness_id')->unsigned()->nullable();
            $table->integer('pengkalan_id')->unsigned()->nullable();
            $table->string('kesiapsiagaan')->nullable();
            $table->integer('pegawai_operasi_id')->unsigned()->nullable();
            $table->integer('pegawai_bertugas_id')->unsigned()->nullable();
            $table->integer('bowser_id')->unsigned()->nullable();
            $table->integer('opsroom_id')->unsigned()->nullable();
            $table->integer('pemandu_id')->unsigned()->nullable();
            $table->integer('pemandu_oc_id')->unsigned()->nullable();
            $table->integer('pengelia_id')->unsigned()->nullable();
            $table->longText('catatan')->nullable();
            $table->integer('created_by')->unsigned()->nullable();
            $table->integer('updated_by')->unsigned()->nullable();
            $table->timestamps();

            $table->foreign('readiness_id')->references('id')->on('readiness')->onDelete('set null');
            $table->foreign('pengkalan_id')->references('id')->on('pengkalan')->onDelete('set null');
            $table->foreign('pegawai_operasi_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('pegawai_bertugas_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('bowser_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('opsroom_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('pemandu_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('pemandu_oc_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('pengelia_id')->references('id')->on('users')->onDelete('set null');

            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('readiness_history');
    }
}
