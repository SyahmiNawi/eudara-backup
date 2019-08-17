<?php

namespace App\Models;

use App\Models\Traits\DateFormattedModel;

class Device extends DateFormattedModel
{
	protected $fillable = [
        'device_id',
        'app_user_id',
        'os_version',
        'os_version_base',
        'os_type',
        'apps_version',
        'push_token',
        'active',
        'api_token',
    ];

    public function app_user()
    {
        return $this->belongsTo(AppUser::class, 'app_user_id', 'id');
    }
}
