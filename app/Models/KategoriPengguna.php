<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriPengguna extends Model
{
    protected $table = 'kategori_pengguna';

    protected $fillable = [
    	'nama'
    ];
}
