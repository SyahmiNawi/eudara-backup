<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanUdara extends Model
{
    protected $table = 'laporan_udara';

    protected $fillable = [
    	'mission_brief_id',
    	'mil',
    	'pol',
    	'civ',
    	'freight',
    	'flying_hour',
    	'sortie'
    ];

    function mission_brief()
    {
    	return $this->belongsTo(MissionBrief::class, 'mission_brief_id');
    }

    function flying_crew()
    {
    	return $this->hasMany(FlyingCrew::class);
    }
}
