<?php

namespace App\Models;

use App\Models\Daerah;
use Illuminate\Database\Eloquent\Model;

class DroneLocation extends Model
{
    protected $table = 'drone_location';

    protected $fillable = [
        'drone_id',
        'daerah_id',
        'negeri_id',
        'latitud',
        'longitud',
        'catatan',
        'created_by',
        'updated_by'
    ];

    public function drone()
    {
        return $this->belongsTo(Drones::class, 'drone_id');
    }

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
}
