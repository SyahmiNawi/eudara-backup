<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Catatan extends Model
{
    protected $table = 'catatan';

    protected $fillable = [
    	'penugasan_pesawat_id',
    	'catatan',
    	'maklumat_kpd',
    	'penerima',
    	'kwt',
    	'diberitahu'
    ];
}
