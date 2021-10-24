<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DepartureArrival extends Model
{
    protected $table = 'departure_arrival';

    protected $fillable = [
    	'penugasan_pesawat_id',
    	'tarikh',
    	'departure_do',
    	'departure_dc',
    	'departure_lokasi',
    	'departure_pax',
    	'departure_freight',
    	'arrival_do',
    	'arrival_dc',
    	'arrival_lokasi',
    	'arrival_pax'
    ];
}
