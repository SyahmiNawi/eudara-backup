<?php

namespace App\Models;

use App\Models\User;
use App\Models\Pengkalan;
use App\Models\Readiness;
use Illuminate\Database\Eloquent\Model;
use App\Models\ReadinessAircraftHistory;

class ReadinessHistory extends Model
{
    protected $table = 'readiness_history';

    protected $fillable = [
        'date',
        'pengkalan_id',
        'readiness_id',
        'kesiapsiagaan',
        'pegawai_operasi_id',
        'pegawai_bertugas_id',
        'bowser_id',
        'opsroom_id',
        'pemandu_id',
        'pemandu_oc_id',
        'pengelia_id',
        'catatan',
        'created_by',
        'updated_by'
    ];

    public function pengkalan()
    {
        return $this->belongsTo(Pengkalan::class, 'pengkalan_id');
    }

    public function readiness()
    {
        return $this->belongsTo(Readiness::class, 'readiness_id');
    }

    public function pegawai_operasi()
    {
        return $this->belongsTo(User::class, 'pegawai_operasi_id');
    }

    public function pegawai_bertugas()
    {
        return $this->belongsTo(User::class, 'pegawai_bertugas_id');
    }

    public function bowser()
    {
        return $this->belongsTo(User::class, 'bowser_id');
    }

    public function opsroom()
    {
        return $this->belongsTo(User::class, 'opsroom_id');
    }

    public function pemandu()
    {
        return $this->belongsTo(User::class, 'pemandu_id');
    }

    public function pemandu_oc()
    {
        return $this->belongsTo(User::class, 'pemandu_oc_id');
    }

    public function pengelia()
    {
        return $this->belongsTo(User::class, 'pengelia_id');
    }

    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updated_pegawai()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function aircraft()
    {
        return $this->hasMany(ReadinessAircraftHistory::class);
    }
}
