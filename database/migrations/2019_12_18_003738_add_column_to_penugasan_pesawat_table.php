<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnToPenugasanPesawatTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('penugasan_pesawat', function (Blueprint $table) {
            $table->integer('cipta_pegawai_id')->unsigned()->nullable();
            $table->integer('sah_pegawai_id')->unsigned()->nullable();

            $table->foreign('cipta_pegawai_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('sah_pegawai_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('penugasan_pesawat', function (Blueprint $table) {
            //
        });
    }
}
