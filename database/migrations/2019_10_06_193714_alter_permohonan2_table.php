<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterPermohonan2Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('permohonan', function (Blueprint $table) {
            $table->integer('sokong_pegawai_id')->unsigned()->nullable();
            $table->integer('peraku_pegawai_id')->unsigned()->nullable();
            $table->integer('lulus_pegawai_id')->unsigned()->nullable();

            $table->foreign('sokong_pegawai_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('peraku_pegawai_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('lulus_pegawai_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
