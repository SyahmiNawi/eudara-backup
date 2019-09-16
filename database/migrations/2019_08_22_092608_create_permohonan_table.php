<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePermohonanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('permohonan', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('agensi_id')->unsigned()->nullable();
            $table->integer('negeri_id')->unsigned()->nullable();
            $table->longText('keterangan_penugasan')->nullable();
            $table->string('tarikh_penugasan')->nullable();
            $table->string('masa_penugasan')->nullable();
            $table->string('rujukan_surat')->nullable();
            $table->string('tarikh_rujukan')->nullable();
            $table->string('file_rujukan')->nullable();
            $table->integer('penglibatan_agensi')->unsigned()->nullable();
            $table->longText('maklumat_lain')->nullable();
            $table->integer('status')->default(0);
            $table->integer('pemohon_id')->unsigned()->nullable();
            $table->longText('remarks')->nullable();
            $table->timestamps();

            $table->foreign('agensi_id')->references('id')->on('agensi')->onDelete('set null');
            $table->foreign('negeri_id')->references('id')->on('negeri')->onDelete('set null');
            $table->foreign('penglibatan_agensi')->references('id')->on('agensi')->onDelete('set null');
            $table->foreign('pemohon_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('permohonan');
    }
}
