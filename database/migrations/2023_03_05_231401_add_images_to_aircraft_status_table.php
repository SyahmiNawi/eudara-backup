<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddImagesToAircraftStatusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('aircraft_status', function (Blueprint $table) {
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
        Schema::table('aircraft_status', function (Blueprint $table) {
            $table->dropColumn('url_path11');
            $table->dropColumn('url_path10');
            $table->dropColumn('url_path9');
            $table->dropColumn('url_path8');
            $table->dropColumn('url_path7');
            $table->dropColumn('url_path6');
        });
    }
}
