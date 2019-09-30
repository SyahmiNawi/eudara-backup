<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterPermohonanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('permohonan', function (Blueprint $table) {
            $table->integer('tindakan_pengkalan')->unsigned()->nullable();
            $table->longText('ulasan')->nullable();
            $table->longText('remark')->nullable();

            $table->foreign('tindakan_pengkalan')->references('id')->on('pengkalan')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
