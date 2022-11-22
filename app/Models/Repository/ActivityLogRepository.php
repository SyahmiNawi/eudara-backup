<?php

namespace App\Models\Repository;

use App\Models\CmsActivity;
use App\Models\Traits\JsGridTrait;

class ActivityLogRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(CmsActivity $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request, $id = null, $module = null, $action = true)
    {
        $query = $this->getQuery();

        if ($module) {
            $query = $query->where('cms_module', 'LIKE', "%$module%");
        }

        if($request->nama) {
            $query = $query->whereHas('user', function ($query) use ($request) {
                $query->where('nama', 'LIKE', "%$request->nama%");
            });
        }

        if (! $action) {
            $query = $query->whereNotNull('action');
        }

        if ($request->cms_module) {
            $query = $query->where('cms_module', 'LIKE', "%$request->cms_module%");
        }

        if ($request->ip_address) {
            $query = $query->where('ip_address', 'LIKE', "%$request->ip_address%");
        }

        if ($request->fingerprint) {
            $query = $query->where('fingerprint', $request->fingerprint);
        }

        if ($request->user_id) {
            $query = $query->where('user_id', "$request->user_id");
        }

        if ($request->cms_url) {
            $query = $query->where('cms_url', 'LIKE', "%$request->cms_url%");
        }

        if ($request->http_method) {
            $query = $query->where('http_method',  'LIKE', "%$request->http_method%");
        }

        if ($request->user_agent) {
            $query = $query->where('user_agent', 'LIKE', "%$request->user_agent%");
        }

        if ($request->action) {
            $query = $query->where('action',  'LIKE', "%$request->action%");
        }

        if ($request->created_at) {
            $query = $this->jsGridDateFilter($query, $request, 'created_at');
        }

        $query = $query->orderBy('created_at', 'desc')->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }

}
