<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingPoint extends Model
{
    protected $table = 'landing_points';

    protected $fillable = [
        'nama_lp',
        'daerah',
        'negeri_id',
        'latitud',
        'longitud',
        'ketinggian',
        'saiz',
        'catatan',
        'url_path',
        'created_by',
        'updated_by'
    ];

    public function negeri()
    {
        return $this->belongsTo(Negeri::class, 'negeri_id');
    }

    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updated_by()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
