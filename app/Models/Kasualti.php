<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kasualti extends Model
{
    protected $table = 'kasualti';

    protected $fillable = [
    	'permohonan_id',
    	'nama',
    	'no_kp',
    	'bangsa',
    	'jantina',
    	'keadaan',
    	'berat',
    ];

    protected $appends = ['type'];

    public function permohonan()
    {
        return $this->belongsTo(Permohonan::class);
    }

    public function getTypeAttribute()
    {
        return 'Kasualti';
    }
}
