<?php
/**
 * Created by PhpStorm.
 * User: hafiq
 * Date: 19/07/2018
 * Time: 2:20 PM
 */

namespace App\Models\Repository;

use App\Models\ConfigurationSystemScheduler;
use App\Models\Traits\JsGridTrait;

class CronRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(ConfigurationSystemScheduler $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery();

        if ($request->description) {
            $query = $query->where('description', "LIKE", "%$request->description%");
        }

        if (isset($request->last_running_time)) {
            $query = $this->jsGridDateFilter($query, $request, 'last_running_time');
        }

        if ($request->sortField) {
            $query = $query->orderBy($request->sortField, $request->sortOrder);
        }

        $query = $query->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }
}