<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddImageToAircraftStatusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('aircraft_status', function (Blueprint $table) {
            $table->string('url_path5')->after('url_path')->nullable();
            $table->string('url_path4')->after('url_path')->nullable();
            $table->string('url_path3')->after('url_path')->nullable();
            $table->string('url_path2')->after('url_path')->nullable();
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
            $table->dropColumn('url_path2');
            $table->dropColumn('url_path3');
            $table->dropColumn('url_path4');
            $table->dropColumn('url_path5');
        });
    }
}
