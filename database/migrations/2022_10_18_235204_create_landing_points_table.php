<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLandingPointsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('landing_points', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nama_lp')->nullable();
            $table->string('daerah')->nullable();
            $table->integer('negeri_id')->unsigned()->nullable();
            $table->string('latitud')->nullable();
            $table->string('longitud')->nullable();
            $table->string('ketinggian')->nullable();
            $table->string('saiz')->nullable();
            $table->longText('catatan')->nullable();
            $table->string('url_path')->nullable();

            $table->integer('created_by')->unsigned()->nullable();
            $table->integer('updated_by')->unsigned()->nullable();
            $table->timestamps();

            $table->foreign('negeri_id')->references('id')->on('negeri')->onDelete('set null');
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
        Schema::dropIfExists('landing_points');
    }
}
