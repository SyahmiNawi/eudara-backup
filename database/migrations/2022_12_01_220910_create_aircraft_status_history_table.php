<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAircraftStatusHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('aircraft_status_history', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('pesawat_id')->unsigned()->nullable();
            $table->bigInteger('aircraft_status_id')->unsigned()->nullable();
            $table->integer('status')->default(0);
            $table->string('url_path')->nullable();
            $table->string('url_path2')->nullable();
            $table->string('url_path3')->nullable();
            $table->string('url_path4')->nullable();
            $table->string('url_path5')->nullable();
            $table->longText('description')->nullable();
            $table->integer('created_by')->unsigned()->nullable();
            $table->integer('updated_by')->unsigned()->nullable();
            $table->timestamps();

            $table->foreign('pesawat_id')->references('id')->on('pesawat')->onDelete('cascade');
            $table->foreign('aircraft_status_id')->references('id')->on('aircraft_status')->onDelete('cascade');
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
        Schema::dropIfExists('aircraft_status_history');
    }
}
