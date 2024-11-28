<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDroneStatusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('drone_status', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('drone_id')->unsigned()->nullable();
            $table->integer('status')->default(0);
            $table->string('url_path')->nullable();
            $table->string('url_path2')->nullable();
            $table->string('url_path3')->nullable();
            $table->string('url_path4')->nullable();
            $table->string('url_path5')->nullable();
            $table->string('url_path6')->nullable();
            $table->string('url_path7')->nullable();
            $table->string('url_path8')->nullable();
            $table->string('url_path9')->nullable();
            $table->string('url_path10')->nullable();
            $table->string('url_path11')->nullable();
            $table->longText('description')->nullable();
            $table->integer('created_by')->unsigned()->nullable();
            $table->integer('updated_by')->unsigned()->nullable();
            $table->timestamps();

            $table->foreign('drone_id')->references('id')->on('drones')->onDelete('set null');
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
        Schema::dropIfExists('drone_status');
    }
}
