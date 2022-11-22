<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceSchedulerTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_scheduler', function (Blueprint $table) {
            $table->bigInteger('maintenance_id')->unsigned()->nullable();
            $table->bigInteger('scheduler_maintenance_id')->unsigned()->nullable();

            $table->foreign('maintenance_id')->references('id')->on('maintenances')->onDelete('cascade');
            $table->foreign('scheduler_maintenance_id')->references('id')->on('scheduler_maintenance')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('maintenance_scheduler');
    }
}
