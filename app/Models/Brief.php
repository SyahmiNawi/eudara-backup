<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brief extends Model
{
    protected $table = 'mission_brief';

    protected $fillable = [
    	'tugas_pesawat_id',
    	'aim',
        's_wind',
        'temp',
        'vis',
        'qnh',
        'cloud',
        'rwy',
        'wx',
        'fuel',
        'n_hours',
        'role',
        'fuel_pump',
        'nstop_kit',
        'traveller',
        'task_sheet',
        'maps',
        'log_cards',
        'f_plan',
        'ground',
        'air',
        'others',
        'height',
        'eet',
        'start_up',
        'min_fuel',
        'leg_fuel',
        'diversion',
        'total_avail',
        'basic_wt',
        'crew_wt',
        'eqpt_wt',
        'opr_wt',
        'fuel_wt',
        'payload',
        'crt_speed',
        'pwd_margin',
        'highest_obs',
        'ten_percent',
        'fifteen_thousand',
        'safety_alt',
        'emergencies',
        'airmanship',
        'notam',
        'new',
        'kemaskini_pegawai_id'
    ];

    public function tugas_pesawat()
    {
        return $this->belongsTo(TugasPesawat::class, 'tugas_pesawat_id');
    }

    public function crew()
    {
        return $this->hasMany(AnakKapal::class, 'mission_brief_id');
    }

    public function laporan_udara()
    {
        return $this->hasOne(LaporanUdara::class, 'mission_brief_id');
    }

    public function pegawai()
    {
        return $this->belongsTo(User::class, 'kemaskini_pegawai_id');
    }
}
