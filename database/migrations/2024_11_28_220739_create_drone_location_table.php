<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDroneLocationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('drone_location', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('drone_id')->unsigned()->nullable();
            $table->integer('negeri_id')->unsigned()->nullable();
            $table->bigInteger('daerah_id')->unsigned()->nullable();
            $table->string('latitud')->nullable();
            $table->string('longitud')->nullable();
            $table->longText('catatan')->nullable();
            $table->integer('created_by')->unsigned()->nullable();
            $table->integer('updated_by')->unsigned()->nullable();
            $table->timestamps();

            $table->foreign('drone_id')->references('id')->on('drones')->onDelete('set null');
            $table->foreign('daerah_id')->references('id')->on('daerah')->onDelete('set null');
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
        Schema::dropIfExists('drone_location');
    }
}
