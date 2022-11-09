<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTechnicalPublicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('technical_publications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('pesawat_id')->unsigned()->nullable();
            $table->string('name');
            $table->longText('description')->nullable();
            $table->date('date')->nullable();
            $table->integer('type')->default(0);
            $table->integer('status')->default(0);
            $table->string('doc_path')->nullable();
            $table->integer('created_by')->unsigned()->nullable();
            $table->integer('updated_by')->unsigned()->nullable();
            $table->timestamps();

            $table->foreign('pesawat_id')->references('id')->on('pesawat')->onDelete('cascade');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('technical_publications');
    }
}
