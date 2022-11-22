<?php

namespace App\Models;

use App\Models\User;
use App\Models\Tasking;
use Illuminate\Database\Eloquent\Model;

class TaskingCrew extends Model
{
    protected $table = 'tasking_crew';

    protected $fillable = [
        'tasking_id',
        'user_id',
    ];

    function user()
    {
    	return $this->belongsTo(User::class, 'user_id');
    }

    function tasking()
    {
    	return $this->belongsTo(Tasking::class, 'tasking_id');
    }
}
