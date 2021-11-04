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
    	'kod_penugasan',
        'active'
    ];

    protected $appends = ['kategori', 'kategori_kod'];


    public function penugasanKetegori()
    {
    	return $this->belongsTo(PenugasanKategori::class, 'kategori_id');
    }

    public function getKategoriAttribute()
    {
        return $this->penugasanKetegori->penugasan_kategori;
    }

    public function getKategoriKodAttribute()
    {
        return $this->penugasanKetegori->kod;
    }
}
