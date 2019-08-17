<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nama');
            $table->integer('jawatan_id')->unsigned()->nullable();
            $table->string('nama_panggilan')->nullable();
            $table->string('email')->unique();
            $table->string('no_kp')->unique()->nullable();
            $table->string('no_badan')->nullable();
            $table->integer('gred_id')->unsigned()->nullable();
            $table->integer('kategory_id')->unsigned()->nullable();
            $table->integer('pengkalan_id')->unsigned()->nullable();
            $table->integer('negeri_id')->unsigned()->nullable();
            $table->boolean('jantina')->nullable();
            $table->string('bangsa')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
