<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenugasanPesawat extends Model
{
    protected $table = 'penugasan_pesawat';

    protected $fillable = [
    	'permohonan_id'
    ];
}
