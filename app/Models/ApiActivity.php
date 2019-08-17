<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiActivity extends Model
{
    protected $fillable = [
        'device_id',
        'api_url',
        'api_method',
        'ip_address',
        'user_agent'
    ];

    protected $with = ['device'];

    public function device()
    {
        return $this->belongsTo(MobileUser::class, 'device_id');
    }
}
