<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterPartItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('part_items', function (Blueprint $table) {
            $table->renameColumn('serial', 'serial_in');
            $table->renameColumn('quantity', 'quantity_in');
        });

        Schema::table('part_items', function (Blueprint $table) {
            $table->string('serial_out')->nullable()->after('serial_in');

            $table->string('quantity_out')->nullable()->after('quantity_in');

            $table->string('part_number_in')->nullable()->after('quantity_out');
            $table->string('part_number_out')->nullable()->after('part_number_in');

            $table->string('description_in')->nullable()->after('part_number_out');
            $table->string('description_out')->nullable()->after('description_in');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('part_items', function (Blueprint $table) {
            $table->renameColumn('quantity_in', 'quantity');
            $table->renameColumn('serial_in', 'serial');
            $table->dropColumn('quantity_out');
            $table->dropColumn('part_number_in');
            $table->dropColumn('part_number_out');
            $table->dropColumn('description_in');
            $table->dropColumn('description_out');
        });
    }
}
