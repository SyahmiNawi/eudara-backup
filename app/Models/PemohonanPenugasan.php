<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemohonanPenugasan extends Model
{
    protected $table = 'permohonan_penugasan';

    protected $fillable = [
    	'permohonan_id',
    	'penugasan_id'
    ];
}
