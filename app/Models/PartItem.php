<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartItem extends Model
{
    protected $table = 'part_items';

    protected $fillable = [
        'maintenance_id',
        'part_in',
        'part_out',
        'serial',
        'quantity'
    ];

    public function maintenance()
    {
        return $this->belongsTo(Maintenance::class, 'maintenance_id');
    }
}
