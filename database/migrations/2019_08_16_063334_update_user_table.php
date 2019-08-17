<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('jawatan_id')->references('id')->on('jawatan')->onDelete('set null');
            $table->foreign('gred_id')->references('id')->on('gred')->onDelete('set null');
            $table->foreign('kategory_id')->references('id')->on('kategori_pengguna')->onDelete('set null');
            $table->foreign('pengkalan_id')->references('id')->on('pengkalan')->onDelete('set null');
            $table->foreign('negeri_id')->references('id')->on('negeri')->onDelete('set null');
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
