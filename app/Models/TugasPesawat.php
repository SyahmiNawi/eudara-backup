<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TugasPesawat extends Model
{
    protected $table = 'tugas_pesawat';

    protected $fillable = [
    	'penugasan_pesawat_id',
    	'pesawat_id',
    	'rujukan_pegawai_id'
    ];

    public function pesawat()
    {
    	return $this->belongsTo(Pesawat::class, 'pesawat_id');
    }

    public function pegawai()
    {
        return $this->belongsTo(User::class, 'rujukan_pegawai_id');
    }

    public function brief()
    {
        return $this->hasOne(Brief::class, 'tugas_pesawat_id');
    }

    public function laporan_udara()
    {
        return $this->hasOne(LaporanUdara::class);
    }

    public function penugasan_pesawat()
    {
        return $this->belongsTo(PenugasanPesawat::class, 'penugasan_pesawat_id');
    }
}
