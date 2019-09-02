<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMissionBriefTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mission_brief', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('tugas_pesawat_id')->unsigned()->nullable();
            $table->string('aim')->nullable();
            $table->string('s_wind')->nullable();
            $table->string('temp')->nullable();
            $table->string('vis')->nullable();
            $table->string('qnh')->nullable();
            $table->string('cloud')->nullable();
            $table->string('rwy')->nullable();
            $table->string('wx')->nullable();
            $table->string('fuel')->nullable();
            $table->string('n_hours')->nullable();
            $table->string('role')->nullable();
            $table->string('fuel_pump')->nullable();
            $table->string('nstop_kit')->nullable();
            $table->string('traveller')->nullable();
            $table->string('task_sheet')->nullable();
            $table->string('maps')->nullable();
            $table->string('log_cards')->nullable();
            $table->string('f_plan')->nullable();
            $table->string('ground')->nullable();
            $table->longText('others')->nullable();
            $table->string('height')->nullable();
            $table->string('eet')->nullable();
            $table->string('start_up')->nullable();
            $table->string('min_fuel')->nullable();
            $table->string('leg_fuel')->nullable();
            $table->string('diversion')->nullable();
            $table->string('total_avail')->nullable();
            $table->string('basic_wt')->nullable();
            $table->string('crew_wt')->nullable();
            $table->string('eqpt_wt')->nullable();
            $table->string('opr_wt')->nullable();
            $table->string('fuel_wt')->nullable();
            $table->string('payload')->nullable();
            $table->string('crt_speed')->nullable();
            $table->string('pwd_margin')->nullable();
            $table->string('highest_obs')->nullable();
            $table->string('ten_percent')->nullable();
            $table->string('fifteen_thousand')->nullable();
            $table->string('safety_alt')->nullable();
            $table->longText('emergencies')->nullable();
            $table->longText('airmanship')->nullable();
            $table->longText('notam')->nullable();

            $table->foreign('tugas_pesawat_id')->references('id')->on('tugas_pesawat')->onDelete('cascade');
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
        Schema::dropIfExists('mission_brief');
    }
}
