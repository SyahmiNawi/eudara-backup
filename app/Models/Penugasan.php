<?php

namespace App\Models;

use App\Models\PenugasanKategori;
use Illuminate\Database\Eloquent\Model;

class Penugasan extends Model
{
    protected $table = 'penugasan';

    protected $fillable = [
    	'kategori_id',
    	'nama_penugasan',
    	'kod_penugasan'
    ];

    public function penugasanKetegori()
    {
    	return $this->belongsTo(PenugasanKategori::class, 'id', 'kategori_id');
    }
}
