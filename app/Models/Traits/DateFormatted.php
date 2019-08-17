<?php
/**
 * Created by PhpStorm.
 * User: hafiq
 * Date: 14/05/2018
 * Time: 9:28 AM
 */

namespace App\Models\Traits;

use Carbon\Carbon;

trait DateFormatted
{
    protected $column_date_formatted = 'd-m-Y H:i:s';
    protected $column_date = ['created_at', 'updated_at'];

    public static function bootDateFormatted()
    {
        static::retrieved(function ($model) {
            if (is_array($model->column_date_formatted)) {
                if (count($model->column_date_formatted) != count($model->column_date)) {
                    throw new \RuntimeException('If Column date Formatted is array, 
                    the formatted array count should be the same as column date');
                }
            }

            if (!is_array($model->column_date)) {
                $model->column_date = [$model->column_date];
            }

            foreach ($model->column_date as $key => $item) {
                $newItem = $item.'_formatted';
                if (isset($model->$item)) {
                    if (is_array($model->column_date_formatted)) {
                        $model->$newItem = Carbon::parse($model->$item)->format($model->column_date_formatted[$key]);
                    } else {
                        $model->$newItem = Carbon::parse($model->$item)->format($model->column_date_formatted);
                    }
                }
            }
        });

        static::updating(function ($model) {
            foreach ($model->column_date as $key => $item) {
                unset($model->{$item.'_formatted'});
            }
        });

        static::creating(function ($model) {
            foreach ($model->column_date as $key => $item) {
                unset($model->{$item.'_formatted'});
            }
        });
    }
}
