<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceCalendarTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_calendar', function (Blueprint $table) {
            $table->bigInteger('maintenance_id')->unsigned()->nullable();
            $table->bigInteger('calendar_maintenance_id')->unsigned()->nullable();

            $table->foreign('maintenance_id')->references('id')->on('maintenances')->onDelete('cascade');
            $table->foreign('calendar_maintenance_id')->references('id')->on('calendar_maintenance')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('maintenance_calendar');
    }
}
