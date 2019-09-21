<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLaporanUdaraTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('laporan_udara', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('mission_brief_id')->unsigned()->nullable();
            $table->string('mil')->nullable();
            $table->string('pol')->nullable();
            $table->string('civ')->nullable();
            $table->longText('freight')->nullable();
            $table->double('flying_hour');
            $table->string('sortie')->nullable();
            $table->timestamps();

            $table->foreign('mission_brief_id')->references('id')->on('mission_brief')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('laporan_udara');
    }
}
