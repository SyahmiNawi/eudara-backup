<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceScheduler extends Model
{
    protected $table = 'maintenance_scheduler';

    public $timestamps = false;

    protected $fillable = [
    	'maintenance_id',
    	'scheduler_maintenance_id',
    ];

    function maintenance()
    {
    	return $this->belongsTo(SchedulerMaintenance::class, 'scheduler_maintenance_id');
    }


}
