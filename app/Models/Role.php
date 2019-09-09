<?php

namespace App\Models;

use Zizaco\Entrust\EntrustRole;

class Role extends EntrustRole
{
    protected $fillable = [
        'display_name',
        'name',
        'supervisor_id',
        'description'
    ];

    protected $with = ['supervisors'];

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function supervisors()
    {
        return $this->belongsTo(Role::class, 'supervisor_id');
    }

    public function getDisplayNameAttribute()
    {
        return ucwords($this->attributes['display_name']);
    }
}
