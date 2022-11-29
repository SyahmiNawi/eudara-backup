<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCategoryToLandingPointsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('landing_points', function (Blueprint $table) {
            $table->integer('category')->default(0)->after('saiz');
            $table->integer('surface')->default(0)->after('saiz');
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
            $table->dropColumn('category');
            $table->dropColumn('surface');
        });
    }
}
