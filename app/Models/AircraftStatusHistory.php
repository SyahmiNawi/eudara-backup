<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AircraftStatusHistory extends Model
{
    protected $table = 'aircraft_status_history';

    protected $fillable = [
        'pesawat_id',
        'aircraft_status_id',
        'status',
        'url_path',
        'url_path2',
        'url_path3',
        'url_path4',
        'url_path5',
        'description',
        'created_by',
        'updated_by'
    ];

    protected $appends = [
        'default_img'
    ];

    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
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
