<?php
/**
 * Created by PhpStorm.
 * User: hafiq
 * Date: 20/07/2018
 * Time: 7:01 PM
 */

namespace App\Models\Traits;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

trait JsGridTrait
{
    public function jsGridDateFilter(Builder $builder, $request, $column_name)
    {
        try {
            $date_range = json_decode($request->{$column_name});
            if ($date_range->from && $date_range->to) {
                $from = Carbon::createFromFormat('d-m-Y', $date_range->from)->toDateString();
                $to = Carbon::createFromFormat('d-m-Y', $date_range->to)->toDateString();
                return $builder->whereRaw(
                    "$column_name >= ? AND $column_name <= ?",
                    array($from . " 00:00:00", $to . " 23:59:59")
                );
            }
        } catch (\Exception $e) {
            $date = Carbon::createFromFormat('d-m-Y', $request->{$column_name})->toDateString();
            return $builder->whereDate($column_name, $date);
        }

        return $builder;
    }

    public function getData($query)
    {
        $data['page'] = $query->currentPage();
        $data['total'] = $query->lastPage();
        $data['records'] = $query->total();
        $data['data'] = $query->items();

        return $data;
    }
}