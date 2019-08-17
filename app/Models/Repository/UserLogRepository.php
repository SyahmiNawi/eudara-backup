<?php
/**
 * Created by PhpStorm.
 * User: hafiq
 * Date: 19/07/2018
 * Time: 2:20 PM
 */

namespace App\Models\Repository;

use App\Models\Traits\JsGridTrait;
use App\Models\UserActivity;

class UserLogRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(UserActivity $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery()->where('type', 'cms')->with('user')->latest();

        if ($request->subject) {
            $query = $query->where('subject', "LIKE", "%$request->subject%");
        }

        if ($request->origin_call) {
            $query = $query->where('origin_call', "LIKE", $request->origin_call);
        }

        if ($request->ip_address) {
            $query = $query->where('ip_address', "LIKE", $request->ip_address);
        }

        if ($request->user_id) {
            $query = $query->where('user_id', "LIKE", $request->user_id);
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

    public function createReportExcel($result)
    {
        return collect($result)->map(function ($item, $key) {
            return [
                'Subject' => $item->subject,
                'Type' => $item->type,
                'Origin Call' => $item->origin_call,
                'User' => $item->user_name,
                'IP Address' => $item->ip_address,
                'User Agent' => $item->user_agent,
                'Date' => $item->created_at
            ];
        });
    }
}