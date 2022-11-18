<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsActivity extends Model
{
    protected $fillable = [
        'fingerprint',
        'user_id',
        'cms_url',
        'cms_module',
        'http_method',
        'ip_address',
        'user_agent',
        'action',
        'request_header',
        'request_body',
    ];

    protected $appends = ['cms_module_studly'];

    protected $with = ['user', 'views'];

    public function getCmsModuleStudlyAttribute()
    {
        return implode(' ', array_map('ucwords', explode('_', $this->attributes['cms_module'])));
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
