<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maklumbalas extends Model
{
    protected $table = 'maklumbalas';

    protected $fillable = [
    	    'permohonan_id',
            'pekerjaan',
            'tahap_pekerjaan',
            'responden',
            'jantina',
            'umur',
            'bangsa',
            'tempat_tinggal',
            'jenis_tugasan',
            'ketepatan',
            'taklimat',
            'hospitaliti',
            'kepantasan',
            'keberanian',
            'peralatan',
            'keselamatan',
            'cadangan',
           	'tempat_bertugas',
            'gred'
    ];

    public function permohonan()
    {
    	return $this->belongsTo(Permohonan::class, 'permohonan_id');
    }
}
