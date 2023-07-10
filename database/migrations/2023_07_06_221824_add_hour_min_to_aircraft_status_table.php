<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddHourMinToAircraftStatusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('aircraft_status', function (Blueprint $table) {
            $table->integer('hour')->after('status')->nullable();
            $table->integer('min')->after('hour')->nullable();
            $table->float('percentage')->after('hour')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('aircraft_status', function (Blueprint $table) {
            $table->dropColumn('hour');
            $table->dropColumn('min');
            $table->dropColumn('percentage');
        });
    }
}
