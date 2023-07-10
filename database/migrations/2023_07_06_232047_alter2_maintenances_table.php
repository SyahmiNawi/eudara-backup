<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class Alter2MaintenancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('maintenances', function (Blueprint $table) {
            $table->string('man_hours')->nullable()->after('pesawat_id');
            $table->string('engine1_hour')->nullable()->after('engine1');
            $table->string('engine1_min')->nullable()->after('engine1');
            $table->string('engine2_hour')->nullable()->after('engine2');
            $table->string('engine2_min')->nullable()->after('engine2');
            $table->string('apu_hours_hour')->nullable()->after('apu_hours');
            $table->string('apu_hours_min')->nullable()->after('apu_hours');
            $table->string('current_hours_hour')->nullable()->after('current_hours');
            $table->string('current_hours_min')->nullable()->after('current_hours');
            $table->integer('smi_type')->nullable()->after('work_type');
            $table->longText('others')->nullable()->after('smi_type');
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
            $table->dropColumn('man_hours');
            $table->dropColumn('engine1_hour');
            $table->dropColumn('engine1_min');
            $table->dropColumn('engine2_hour');
            $table->dropColumn('engine2_min');
            $table->dropColumn('apu_hours_hour');
            $table->dropColumn('apu_hours_min');
            $table->dropColumn('current_hours_hour');
            $table->dropColumn('current_hours_min');
            $table->dropColumn('smi_type');
            $table->dropColumn('others');
        });
    }
}
