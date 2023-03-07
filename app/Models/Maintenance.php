<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    protected $table = 'maintenances';

    protected $fillable = [
        'pesawat_id',
        'current_hours',
        'remarks',
        'engine1',
        'engine2',
        'landing_cycle',
        'apu_hours',
        'work_order',
        'work_type',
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

    public function getFilePathAttribute()
    {
        if ($this->doc_path) {
            return get_store_file($this->doc_path);
        }

        return null;
    }
}
