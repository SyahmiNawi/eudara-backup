<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanUdara extends Model
{
    protected $table = 'laporan_udara';

    protected $fillable = [
    	'mission_brief_id',
        'bomba',
    	'mil',
    	'pol',
    	'civ',
    	'freight',
    	'flying_hour',
    	'sortie',
        'operation_detail',
        'others'
    ];

    protected $appends = ['tarikh_penugasan', 'month', 'year', 'kod_penugasan'];

    function mission_brief()
    {
    	return $this->belongsTo(Brief::class, 'mission_brief_id');
    }

    function flying_crew()
    {
    	return $this->hasMany(FlyingCrew::class);
    }

    function flight()
    {
        return $this->hasMany(FlightDetail::class);
    }

    public function getTarikhPenugasanAttribute()
    {
        return $this->mission_brief->tugas_pesawat->penugasan_pesawat->permohonan->tarikh_penugasan ?? null;
    }

    public function getYearAttribute()
    {
        return \Carbon\Carbon::parse($this->tarikh_penugasan)->format('Y') ?? null;
    }

    public function getMonthAttribute()
    {
        return \Carbon\Carbon::parse($this->tarikh_penugasan)->format('m') ?? null;
    }

    public function getKodPenugasanAttribute()
    {
        return $this->mission_brief->tugas_pesawat->penugasan_pesawat->permohonan->penugasan[0]->kod_penugasan ?? null;
    }
}
