<?php

namespace App\Models;

use App\Library\CronDecryptor;
use Illuminate\Database\Eloquent\Model;

class ConfigurationSystemScheduler extends Model
{

    protected $fillable = [
        'command_key',
        'command_name',
        'description',
        'cron',
        'active',
        'last_running_time'
    ];

    protected $appends = [
        'translator',
        'cron_array',
    ];

    public function getTranslatorAttribute()
    {
        try {
            return CronDecryptor::fromCronString($this->cron)->asNaturalLanguage();
        } catch (\Exception $e) {
            return null;
        }
    }

    public function getCronArrayAttribute()
    {
        $crons = $this->attributes['cron'];

        $cron_array = explode(' ', $crons);

        $array['minute'] = $cron_array[0];
        $array['hour'] = $cron_array[1];
        $array['day'] = $cron_array[2];
        $array['month'] = $cron_array[3];
        $array['dow'] = $cron_array[4];

        return $array;
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }
}
