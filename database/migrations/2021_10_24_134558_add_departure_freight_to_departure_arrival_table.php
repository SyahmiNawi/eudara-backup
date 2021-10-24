<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddDepartureFreightToDepartureArrivalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('departure_arrival', function (Blueprint $table) {
            $table->string('departure_freight')->nullable()->after('departure_pax');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('departure_arrival', function (Blueprint $table) {
            $table->dropColumn('departure_freight');
        });
    }
}
