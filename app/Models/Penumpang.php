<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penumpang extends Model
{
    protected $table = 'penumpang';

    protected $fillable = [
    	'permohonan_id',
    	'nama',
    	'no_kp',
    	'bangsa',
    	'jantina',
    	'berat',
    ];

    public function permohonan()
    {
    	return $this->belongsTo(Permohonan::class);
    }
}
