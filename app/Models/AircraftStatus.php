<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AircraftStatus extends Model
{
    protected $table = 'aircraft_status';

    protected $fillable = [
        'pesawat_id',
        'status',
        'url_path',
        'description',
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

    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updated_by()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function pesawat()
    {
        return $this->belongsTo(Pesawat::class, 'pesawat_id');
    }

    public function getDefaultImgAttribute()
    {
        return asset('img/image-placeholder.jpg');
    }
}
