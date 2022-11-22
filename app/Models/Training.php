<?php

namespace App\Models;

use App\Models\TrainingCrew;
use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    protected $table = 'training';

    protected $fillable = [
        'pesawat_id',
        'etd',
        'duration',
        'route',
        'remarks'
    ];

    function crews()
    {
    	return $this->hasMany(TrainingCrew::class);
    }

    public function pesawat()
    {
        return $this->belongsTo(Pesawat::class, 'pesawat_id');
    }
}
