<?php

namespace App\Models;

use App\Models\User;
use App\Models\Agensi;
use App\Models\Barang;
use App\Models\Lokasi;
use App\Models\Negeri;
use App\Models\Kasualti;
use App\Models\Penugasan;
use App\Models\Penumpang;
use App\Models\PenugasanPesawat;
use Illuminate\Database\Eloquent\Model;

class Permohonan extends Model
{
    protected $table = 'permohonan';

    protected $fillable = [
    	'agensi_id',
    	'negeri_id',
    	'keterangan_penugasan',
    	'tarikh_penugasan',
    	'masa_penugasan',
    	'rujukan_surat',
    	'tarikh_rujukan',
    	'file_rujukan',
    	'penglibatan_agensi',
    	'maklumat_lain',
        'pemohon_id',
        'sokong_pegawai_id',
        'peraku_pegawai_id',
        'lulus_pegawai_id',
        'status',
        'tindakan_pengkalan',
        'ulasan',
        'remark'
    ];

    protected $appends = ['file_path', 'no_permohonan', 'month', 'year'];

    protected $with = ['penugasan'];

    public function penugasan_pesawat()
    {
        return $this->hasOne(PenugasanPesawat::class, 'permohonan_id');
    }

    public function agensi()
    {
        return $this->belongsTo(Agensi::class, 'agensi_id');
    }

    public function penglibatan()
    {
        return $this->belongsTo(Agensi::class, 'penglibatan_agensi');
    }

    public function negeri()
    {
        return $this->belongsTo(Negeri::class, 'negeri_id');
    }

    public function penumpang()
    {
        return $this->hasMany(Penumpang::class, 'permohonan_id');
    }

    public function maklumbalas()
    {
        return $this->hasMany(Maklumbalas::class, 'permohonan_id');
    }

    public function penugasan()
    {
        return $this->belongsToMany(Penugasan::class, 'permohonan_penugasan');
    }

    public function kasualti()
    {
    	return $this->hasMany(Kasualti::class, 'permohonan_id');
    }

    public function barang()
    {
    	return $this->hasMany(Barang::class, 'permohonan_id');
    }

    public function lokasi()
    {
    	return $this->hasMany(Lokasi::class, 'permohonan_id');
    }

    public function pegawai()
    {
    	return $this->hasMany(Pegawai::class, 'permohonan_id');
    }

    public function pemohon()
    {
        return $this->belongsTo(User::class, 'pemohon_id');
    }

    public function pengkalan()
    {
        return $this->belongsTo(Pengkalan::class, 'tindakan_pengkalan');
    }

    public function penyokong()
    {
        return $this->belongsTo(User::class, 'sokong_pegawai_id');
    }

    public function pelulus()
    {
        return $this->belongsTo(User::class, 'lulus_pegawai_id');
    }

    public function peraku()
    {
        return $this->belongsTo(User::class, 'peraku_pegawai_id');
    }

    public function getFilePathAttribute()
    {
        if($this->file_rujukan)
        {
            return get_store_file($this->file_rujukan);
        }

        return null;
    }

    public function getNoPermohonanAttribute($value='')
    {
        return \Carbon\Carbon::parse($this->tarikh_penugasan)->format('Y/m') .'/'. $this->penugasan[0]->kod_penugasan .'/'. ($this->id + 1000);
    }

    public function getYearAttribute($value='')
    {
        return \Carbon\Carbon::parse($this->tarikh_penugasan)->format('Y');
    }

    public function getMonthAttribute($value='')
    {
        return \Carbon\Carbon::parse($this->tarikh_penugasan)->format('m');
    }
}
