<?php

namespace App\Models;

use App\Models\User;
use App\Models\ReadinessHistory;
use Illuminate\Database\Eloquent\Model;

class ReadinessAircraftHistory extends Model
{
    protected $table = 'readiness_aircraft_history';

    protected $fillable = [
        'readiness_history_id',
        'pesawat_id',
        'lokasi_terkini',
        'komander_id',
        'pilot_id',
        'engineer_id',
        'aqm1_id',
        'aqm2_id',
        'ketua_paskub_id',
        'paskub1_id',
        'paskub2_id',
        'paskub3_id',
        'paskub4_id',
    ];

    public function readiness()
    {
        return $this->belongsTo(ReadinessHistory::class, 'readiness_history_id');
    }

    public function pesawat()
    {
        return $this->belongsTo(Pesawat::class, 'pesawat_id');
    }

    public function komander()
    {
        return $this->belongsTo(User::class, 'komander_id');
    }

    public function pilot()
    {
        return $this->belongsTo(User::class, 'pilot_id');
    }

    public function engineer()
    {
        return $this->belongsTo(User::class, 'engineer_id');
    }

    public function aqm1()
    {
        return $this->belongsTo(User::class, 'aqm1_id');
    }

    public function aqm2()
    {
        return $this->belongsTo(User::class, 'aqm2_id');
    }

    public function ketua_paskub()
    {
        return $this->belongsTo(User::class, 'ketua_paskub_id');
    }

    public function paskub1()
    {
        return $this->belongsTo(User::class, 'paskub1_id');
    }

    public function paskub2()
    {
        return $this->belongsTo(User::class, 'paskub2_id');
    }

    public function paskub3()
    {
        return $this->belongsTo(User::class, 'paskub3_id');
    }

    public function paskub4()
    {
        return $this->belongsTo(User::class, 'paskub4_id');
    }

}
