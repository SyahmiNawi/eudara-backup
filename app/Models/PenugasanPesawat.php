<?php

namespace App\Models;

use App\Models\Catatan;
use App\Models\AnakKapal;
use App\Models\TugasPesawat;
use App\Models\DepartureArrival;
use Illuminate\Database\Eloquent\Model;

class PenugasanPesawat extends Model
{
    protected $table = 'penugasan_pesawat';

    protected $fillable = [
    	'permohonan_id',
        'laporan_darat',
        'status',
        'maklumat',
        'cipta_pegawai_id',
        'sah_pegawai_id'
    ];

    public function permohonan()
    {
        return $this->belongsTo(Permohonan::class, 'permohonan_id');
    }

    public function pesawat()
    {
        return $this->hasMany(TugasPesawat::class, 'penugasan_pesawat_id');
    }

    public function departure_arrival()
    {
        return $this->hasMany(DepartureArrival::class, 'penugasan_pesawat_id');
    }

    public function catatan()
    {
        return $this->hasMany(Catatan::class, 'penugasan_pesawat_id');
    }

    function cipta_pegawai()
    {
        return $this->belongsTo(User::class, 'cipta_pegawai_id');
    }

    function sah_pegawai()
    {
        return $this->belongsTo(User::class, 'sah_pegawai_id');
    }
}
