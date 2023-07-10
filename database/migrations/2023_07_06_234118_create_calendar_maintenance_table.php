<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCalendarMaintenanceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('calendar_maintenance', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('name');
            $table->integer('pesawat_id')->unsigned()->nullable();
            $table->foreign('pesawat_id')->references('id')->on('pesawat')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('calendar_maintenance');
    }
}
