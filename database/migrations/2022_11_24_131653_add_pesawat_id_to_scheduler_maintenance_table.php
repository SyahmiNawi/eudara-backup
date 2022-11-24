<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPesawatIdToSchedulerMaintenanceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('scheduler_maintenance', function (Blueprint $table) {
            $table->integer('pesawat_id')->unsigned()->nullable();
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
        Schema::table('scheduler_maintenance', function (Blueprint $table) {
            //
        });
    }
}
