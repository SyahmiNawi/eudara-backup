<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PegawaiDarat extends Model
{
    protected $table = 'pegawai_darat';

    protected $fillable = [
    	'laporan_darat_id',
    	'nama',
    	'tugas',
    	'catatan'
    ];
}
