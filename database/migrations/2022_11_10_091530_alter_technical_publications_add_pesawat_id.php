<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterTechnicalPublicationsAddPesawatId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('technical_publications', function (Blueprint $table) {
            $table->integer('pesawat_id')->before('name')->unsigned()->nullable();
            $table->foreign('pesawat_id')->references('id')->on('pesawat')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('technical_publications', function (Blueprint $table) {
            $table->dropColumn('pesawat_id');
        });
    }
}
