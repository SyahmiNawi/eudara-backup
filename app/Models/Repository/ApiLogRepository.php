<?php
/**
 * Created by PhpStorm.
 * User: hafiq
 * Date: 19/07/2018
 * Time: 2:20 PM
 */

namespace App\Models\Repository;

use App\Models\ApiActivity;
use App\Models\Traits\JsGridTrait;

class ApiLogRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(ApiActivity $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery()->latest();

        if ($request->device_id) {
            $query = $query->where('device_id', $request->device_id);
        }

        if ($request->api_url) {
            $query = $query->where('api_url', "LIKE", "%$request->api_url%");
        }

        if ($request->api_method) {
            $query = $query->where('api_method', "LIKE", "%$request->api_method%");
        }

        if ($request->ip_address) {
            $query = $query->where('ip_address', "LIKE", "%$request->ip_address%");
        }

        if ($request->user_agent) {
            $query = $query->where('user_agent', "LIKE", "%$request->user_agent%");
        }

        if (isset($request->created_at)) {
            $query = $this->jsGridDateFilter($query, $request, 'created_at');
        }

        if ($request->sortField) {
            $query = $query->orderBy($request->sortField, $request->sortOrder);
        }

        $query = $query->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }
}