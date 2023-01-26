<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddDaerahIdToLandingPointTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('landing_points', function (Blueprint $table) {
            $table->bigInteger('daerah_id')->unsigned()->nullable()->after('daerah');
            $table->foreign('daerah_id')->references('id')->on('daerah')->onDelete('set null');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('landing_points', function (Blueprint $table) {
            $table->dropColumn('daerah_id');
        });
    }
}
