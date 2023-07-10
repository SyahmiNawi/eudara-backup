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
        'serial_in',
        'serial_out',
        'quantity_in',
        'quantity_out',
        'part_number_in',
        'part_number_out',
        'description_in',
        'description_out',
        'unit'
    ];

    public function maintenance()
    {
        return $this->belongsTo(Maintenance::class, 'maintenance_id');
    }
}
