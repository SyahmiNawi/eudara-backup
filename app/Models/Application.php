<?php

namespace App\Models;

use App\Models\Traits\DateFormattedModel;

class Application extends DateFormattedModel
{
    protected $fillable = [
        'app_version',
        'app_package_name',
        'update_type',
        'os_type',
        'app_link'
    ];
}
