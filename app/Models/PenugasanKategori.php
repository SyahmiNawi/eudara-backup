<?php

namespace App\Models;

use App\Models\Penugasan;
use Illuminate\Database\Eloquent\Model;

class PenugasanKategori extends Model
{
    protected $table = 'penugasan_kategori';

    protected $fillable = ['penugasan_kategori','kod'];

    public function penugasan()
    {
    	return $this->hasMany(Penugasan::class, 'kategori_id');
    }
}
