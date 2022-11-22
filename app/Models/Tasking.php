<?php

namespace App\Models;

use App\Models\TaskingCrew;
use Illuminate\Database\Eloquent\Model;

class Tasking extends Model
{
    protected $table = 'tasking';

    protected $fillable = [
        'pesawat_id',
        'etd',
        'duration',
        'route',
        'remarks'
    ];

    function crews()
    {
    	return $this->hasMany(TaskingCrew::class);
    }

    public function pesawat()
    {
        return $this->belongsTo(Pesawat::class, 'pesawat_id');
    }
}
