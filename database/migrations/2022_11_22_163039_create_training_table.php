<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTrainingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('training', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('pesawat_id')->unsigned()->nullable();
            $table->dateTime('etd')->nullable();
            $table->string('duration')->nullable();
            $table->longText('route')->nullable();
            $table->longText('remarks')->nullable();
            $table->timestamps();

            $table->foreign('pesawat_id')->references('id')->on('pesawat')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('training');
    }
}
