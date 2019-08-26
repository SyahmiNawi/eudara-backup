<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesawat extends Model
{
    protected $table = 'pesawat';

    protected $fillable = [
    	'nama_pesawat',
    	'isy_panggilan'
    ];
}
