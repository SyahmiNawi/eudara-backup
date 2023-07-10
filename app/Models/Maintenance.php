<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    protected $table = 'maintenances';

    protected $fillable = [
        'pesawat_id',
        'current_hours',
        'man_hours',
        'current_hours_hour',
        'current_hours_min',
        'remarks',
        'engine1',
        'engine1_hour',
        'engine2_hour',
        'engine1_min',
        'engine2_min',
        'engine2',
        'landing_cycle',
        'apu_hours',
        'apu_hours_hour',
        'apu_hours_min',
        'work_order',
        'work_type',
        'smi_type',
        'others',
        'schedule_maintenance',
        'description',
        'date_in',
        'date_out',
        'status',
        'date_estimated',
        'doc_path',
        'created_by',
        'updated_by'
    ];

    protected $appends = ['file_path'];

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

    public function part()
    {
        return $this->hasMany(PartItem::class, 'maintenance_id');
    }

    public function schedule()
    {
        return $this->hasMany(MaintenanceScheduler::class);
    }

    public function calendar()
    {
        return $this->hasMany(MaintenanceCalendar::class);
    }

    public function date_estimate()
    {
        return $this->hasMany(MaintenanceDateEstimate::class);
    }

    public function getFilePathAttribute()
    {
        if ($this->doc_path) {
            return get_store_file($this->doc_path);
        }

        return null;
    }
}
