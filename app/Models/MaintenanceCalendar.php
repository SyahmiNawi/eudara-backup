<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceCalendar extends Model
{
    protected $table = 'maintenance_calendar';

    public $timestamps = false;

    protected $fillable = [
    	'maintenance_id',
    	'calendar_maintenance_id',
    ];

    function maintenance()
    {
    	return $this->belongsTo(CalendarMaintenance::class, 'calendar_maintenance_id');
    }


}
