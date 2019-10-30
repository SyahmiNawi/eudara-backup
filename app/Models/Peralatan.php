<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peralatan extends Model
{
    protected $table = 'peralatan';

    protected $fillable = [
    	'laporan_darat_id',
    	'peralatan',
    	'kuantiti',
    	'catatan'
    ];
}
