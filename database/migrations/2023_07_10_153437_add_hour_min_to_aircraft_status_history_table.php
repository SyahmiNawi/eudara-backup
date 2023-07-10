<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddHourMinToAircraftStatusHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('aircraft_status_history', function (Blueprint $table) {
            $table->integer('hour')->after('status')->nullable();
            $table->integer('min')->after('hour')->nullable();
            $table->float('percentage')->after('hour')->nullable();
            $table->string('url_path11')->after('url_path5')->nullable();
            $table->string('url_path10')->after('url_path5')->nullable();
            $table->string('url_path9')->after('url_path5')->nullable();
            $table->string('url_path8')->after('url_path5')->nullable();
            $table->string('url_path7')->after('url_path5')->nullable();
            $table->string('url_path6')->after('url_path5')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('aircraft_status_history', function (Blueprint $table) {
            $table->dropColumn('hour');
            $table->dropColumn('min');
            $table->dropColumn('percentage');
            $table->dropColumn('url_path11');
            $table->dropColumn('url_path10');
            $table->dropColumn('url_path9');
            $table->dropColumn('url_path8');
            $table->dropColumn('url_path7');
            $table->dropColumn('url_path6');
        });
    }
}
