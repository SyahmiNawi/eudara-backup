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

    protected $appends = ['type'];

    public function permohonan()
    {
    	return $this->belongsTo(Permohonan::class);
    }

    public function getTypeAttribute()
    {
        return 'Penumpang';
    }
}
