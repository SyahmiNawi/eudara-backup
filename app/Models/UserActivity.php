<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserActivity extends Model
{
    protected $fillable = [
        'subject',
        'type',
        'origin_call',
        'origin_detail',
        'user_id',
        'ip_address',
        'user_agent',
    ];

    protected $appends = ['user_name'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getUserNameAttribute()
    {
        return $this->user->username;
    }
}
