<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mangsa extends Model
{
    protected $table = 'mangsa';

    protected $fillable = [
    	'laporan_darat_id',
    	'nama',
    	'jantina',
    	'umur',
    	'catatan'
    ];
}
