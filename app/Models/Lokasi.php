<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    protected $table = 'lokasi';

    protected $fillable = [
    	'permohonan_id',
    	'cardinal_lat',
    	'degree_lat',
    	'minute_lat',
    	'second_lat',
    	'cardinal_long',
    	'degree_long',
    	'minute_long',
    	'second_long',
    	'lokasi'
    ];
}
