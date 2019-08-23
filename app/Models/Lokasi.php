<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    protected $table = 'lokasi';

    protected $fillable = [
    	'permohonan_id',
    	'latitude',
    	'longitude',
    	'lokasi'
    ];
}
