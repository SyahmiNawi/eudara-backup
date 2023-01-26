<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddHeightTypeToLandingPointTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('landing_points', function (Blueprint $table) {
            $table->integer('ketinggian_type')->default(0)->after('ketinggian');
            $table->integer('saiz_type')->default(0)->after('saiz');
            $table->string('cardinal_lat')->nullable();
            $table->string('degree_lat')->nullable();
            $table->string('minute_lat')->nullable();
            $table->string('second_lat')->nullable();
            $table->string('cardinal_long')->nullable();
            $table->string('degree_long')->nullable();
            $table->string('minute_long')->nullable();
            $table->string('second_long')->nullable();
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
            $table->dropColumn('ketinggian_type');
            $table->dropColumn('saiz_type');
            $table->dropColumn('cardinal_lat');
            $table->dropColumn('degree_lat');
            $table->dropColumn('minute_lat');
            $table->dropColumn('second_lat');
            $table->dropColumn('cardinal_long');
            $table->dropColumn('degree_long');
            $table->dropColumn('minute_long');
            $table->dropColumn('second_long');
        });
    }
}
