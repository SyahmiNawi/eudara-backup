<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlightDetail extends Model
{
    protected $table = 'flight_detail';

    protected $fillable = [
    	'laporan_udara_id',
    	'actual_date',
    	'actual_time',
    	'flight_time',
    	'route',
    	'pax',
    	'freight_detail'
    ];
}
