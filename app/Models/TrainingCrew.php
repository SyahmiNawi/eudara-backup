<?php

namespace App\Models;

use App\Models\User;
use App\Models\Training;
use Illuminate\Database\Eloquent\Model;

class TrainingCrew extends Model
{
    protected $table = 'training_crew';

    protected $fillable = [
        'training_id',
        'user_id',
    ];

    function user()
    {
    	return $this->belongsTo(User::class, 'user_id');
    }

    function training()
    {
    	return $this->belongsTo(Training::class, 'training_id');
    }
}
