<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jentera extends Model
{
    protected $table = 'jentera';

    protected $fillable = [
    	'laporan_darat_id',
    	'jenis',
    	'kuantiti',
    	'catatan'
    ];
}
