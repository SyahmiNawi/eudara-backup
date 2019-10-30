<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanDarat extends Model
{
    protected $table = 'laporan_darat';

    protected $fillable = [
    	'permohonan_id',
    	'keterangan',
    	'user_id',
    ];

    function user()
    {
    	return $this->belongsTo(User::class, 'user_id');
    }

    function permohonan()
    {
    	return $this->belongsTo(Permohonan::class, 'permohonan_id');
    }

    public function mangsa()
    {
    	return $this->hasMany(Mangsa::class, 'laporan_darat_id');
    }

    public function pegawai()
    {
    	return $this->hasMany(PegawaiDarat::class, 'laporan_darat_id');
    }

    public function jentera()
    {
    	return $this->hasMany(Jentera::class, 'laporan_darat_id');
    }

    public function peralatan()
    {
    	return $this->hasMany(Peralatan::class, 'laporan_darat_id');
    }
}
