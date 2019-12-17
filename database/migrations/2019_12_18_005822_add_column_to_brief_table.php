<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnToBriefTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('mission_brief', function (Blueprint $table) {
            $table->integer('kemaskini_pegawai_id')->unsigned()->nullable();

            $table->foreign('kemaskini_pegawai_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('brief', function (Blueprint $table) {
            //
        });
    }
}
