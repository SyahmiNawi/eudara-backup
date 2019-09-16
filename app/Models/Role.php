<?php

namespace App\Models;

use Zizaco\Entrust\EntrustRole;

class Role extends EntrustRole
{
    protected $fillable = [
        'display_name',
        'name',
        'description'
    ];

    // protected $with = ['supervisors'];

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function getDisplayNameAttribute()
    {
        return ucwords($this->attributes['display_name']);
    }
}
