<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterLokasiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lokasi', function (Blueprint $table) {
            $table->dropColumn('latitude')->nullable();
            $table->dropColumn('longitude')->nullable();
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
        Schema::table('lokasi', function (Blueprint $table) {
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->dropColumn('cardinal_lat')->nullable();
            $table->dropColumn('degree_lat')->nullable();
            $table->dropColumn('minute_lat')->nullable();
            $table->dropColumn('second_lat')->nullable();
            $table->dropColumn('Cardinal_long')->nullable();
            $table->dropColumn('degree_long')->nullable();
            $table->dropColumn('minute_long')->nullable();
            $table->dropColumn('second_long')->nullable();
        });
    }
}
