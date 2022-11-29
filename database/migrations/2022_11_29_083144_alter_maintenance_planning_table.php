<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterMaintenancePlanningTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('maintenance_planning', function (Blueprint $table) {
            $table->string('work_order')->nullable()->after('description');
            $table->string('work_package')->nullable()->after('description');
            $table->string('work_sheet')->nullable()->after('description');
            $table->string('part_report')->nullable()->after('description');
            $table->string('tools_report')->nullable()->after('description');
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
            $table->dropColumn('work_order');
            $table->dropColumn('work_package');
            $table->dropColumn('work_sheet');
            $table->dropColumn('part_report');
            $table->dropColumn('tools_report');
        });
    }
}
