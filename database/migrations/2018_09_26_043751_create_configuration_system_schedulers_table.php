<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateConfigurationSystemSchedulersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('configuration_system_schedulers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('hashslug')->nullable()->unique();
            $table->string('command_key')->unique();
            $table->string('command_name')->unique();
            $table->string('description')->nullable();
            $table->string('cron')->default('* * * * *');
            $table->boolean('active')->default(true);
            $table->dateTime('last_running_time')->nullable();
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
        Schema::dropIfExists('configuration_system_schedulers');
    }
}
