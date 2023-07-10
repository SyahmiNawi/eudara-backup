<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalendarMaintenance extends Model
{
    protected $table = 'calendar_maintenance';

    protected $fillable = [
        'name',
        'pesawat_id'
    ];

    public function pesawat()
    {
        return $this->belongsTo(Pesawat::class, 'pesawat_id');
    }
}
