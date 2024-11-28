<?php

namespace App\Models;

use App\Models\Daerah;
use Illuminate\Database\Eloquent\Model;

class LandingPoint extends Model
{
    protected $table = 'landing_points';

    protected $fillable = [
        'nama_lp',
        'daerah',
        'negeri_id',
        'daerah_id',
        'latitud',
        'longitud',
        'ketinggian',
        'saiz',
        'category',
        'surface',
        'catatan',
        'condition',
        'url_path',
        'created_by',
        'updated_by'
    ];

    protected $appends = [
        'default_img'
    ];

    public function negeri()
    {
        return $this->belongsTo(Negeri::class, 'negeri_id');
    }

    public function daerahs()
    {
        return $this->belongsTo(Daerah::class, 'daerah_id');
    }

    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updated_by()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getDefaultImgAttribute()
    {
        return asset('img/image-placeholder.jpg');
    }
}
