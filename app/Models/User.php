<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Zizaco\Entrust\Traits\EntrustUserTrait;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use Notifiable, EntrustUserTrait;

    protected $fillable = [
        'email', 'username', 'active', 'first_name', 'last_name' ,'mobile_phone' ,'password'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $appends = [
        'fake_password', 'current_role'
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getFakePasswordAttribute()
    {
        return md5("secret");
    }

    public function getCurrentRoleAttribute()
    {
        $role = $this->roles;
        if(isset($role[0])) return $role[0]['display_name'];
        return null;
    }

    public function getFirstNameAttribute()
    {
        return ucwords($this->attributes['first_name']);
    }
}
