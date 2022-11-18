<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCmsActivitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cms_activities', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('fingerprint')->nullable();
            $table->integer('user_id')->unsigned()->nullable();

            $table->text('cms_url')->nullable();
            $table->string('cms_module')->nullable();
            $table->string('http_method')->nullable();
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();

            $table->text('action')->nullable();

            $table->longText('request_header')->nullable();
            $table->longText('request_body')->nullable();

            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cms_activities');
    }
}
