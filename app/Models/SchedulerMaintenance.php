<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchedulerMaintenance extends Model
{
    protected $table = 'scheduler_maintenance';

    protected $fillable = [
        'name',
        'pesawat_id'
    ];

    public function pesawat()
    {
        return $this->belongsTo(Pesawat::class, 'pesawat_id');
    }
}
