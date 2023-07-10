<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceDateEstimate extends Model
{
    protected $table = 'maintenance_date_estimate';

    public $timestamps = false;

    protected $fillable = [
        'maintenance_id',
        'date_estimated',
    ];

    public function maintenance()
    {
        return $this->belongsTo(Maintenance::class, 'maintenance_id');
    }
}
