<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterMaintenancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('maintenances', function (Blueprint $table) {
            $table->longText('remarks')->nullable()->after('description');
            $table->string('engine1')->nullable()->after('current_hours');
            $table->string('engine2')->nullable()->after('current_hours');
            $table->string('landing_cycle')->nullable()->after('current_hours');
            $table->string('apu_hours')->nullable()->after('current_hours');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('maintenances', function (Blueprint $table) {
            $table->dropColumn('remarks');
            $table->dropColumn('engine1');
            $table->dropColumn('engine2');
            $table->dropColumn('landing_cycle');
            $table->dropColumn('apu_hours');
        });
    }
}
