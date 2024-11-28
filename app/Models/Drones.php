<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Drones extends Model
{
    protected $table = 'drones';

    protected $fillable = [
    	'name',
    	'isy_panggilan'
    ];
}
