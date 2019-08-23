<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai';

    protected $fillable = [
    	'permohonan_id',
    	'nama',
    	'jawatan',
    	'no_phone',
    ];
}
