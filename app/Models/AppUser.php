<?php

namespace App\Models;

use App\Library\Utils;
use App\Models\Traits\DateFormattedModel;

class AppUser extends DateFormattedModel
{
    protected $fillable = [
        'email',
        'first_name',
        'last_name' ,
        'mobile_phone',
        'username',
        'password',
        'pin_number',
        'pin_created_at',
        'verified'
    ];

    public function device()
    {
        return $this->hasMany(Device::class);
    }

    public function scopeVisibleOnly($query)
    {
        $query->select(['id', 'email', 'first_name', 'last_name', 'mobile_phone', 'username']);
    }

    public function getAccessTokenAttribute()
    {
        if ($this->attributes['access_token']) {
            return Utils::aesEncrypt($this->attributes['access_token']);
        }

        return null;
    }
}
