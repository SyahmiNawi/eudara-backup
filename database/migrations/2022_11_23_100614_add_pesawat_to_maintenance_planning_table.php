<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPesawatToMaintenancePlanningTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('maintenance_planning', function (Blueprint $table) {
            $table->integer('pesawat_id')->unsigned()->nullable()->after('name');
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
        Schema::table('maintenance_planning', function (Blueprint $table) {
            //
        });
    }
}
