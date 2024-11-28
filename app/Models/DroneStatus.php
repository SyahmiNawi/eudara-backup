<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DroneStatus extends Model
{
    protected $table = 'drone_status';

    protected $fillable = [
        'drone_id',
        'status',
        'url_path',
        'url_path2',
        'url_path3',
        'url_path4',
        'url_path5',
        'url_path6',
        'url_path7',
        'url_path8',
        'url_path9',
        'url_path10',
        'url_path11',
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

    public function updated_by()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function drone()
    {
        return $this->belongsTo(Drones::class, 'drone_id');
    }

    public function history()
    {
        return $this->hasMany(DroneStatusHistory::class, 'drone_status_id');
    }

    public function getDefaultImgAttribute()
    {
        return asset('img/image-placeholder.jpg');
    }
}
