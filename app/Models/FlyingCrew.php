<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlyingCrew extends Model
{
    protected $table = 'flying_crew';

    protected $fillable = [
		'user_id',
        'laporan_udara_id',
        'hour',
        'mission_date',
        'type'
    ];

    function users()
    {
    	return $this->belongsTo(User::class, 'user_id');
    }

    function laporan_udara()
    {
    	return $this->belongsTo(LaporanUdara::class, 'laporan_udara_id');
    }
}
