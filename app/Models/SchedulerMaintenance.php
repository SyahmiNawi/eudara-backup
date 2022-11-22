<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchedulerMaintenance extends Model
{
    protected $table = 'scheduler_maintenance';

    protected $fillable = [
        'name',
    ];
}
