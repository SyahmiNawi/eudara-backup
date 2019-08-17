<?php
/**
 * Created by PhpStorm.
 * User: hafiq
 * Date: 23/08/2018
 * Time: 11:37 AM
 */

namespace App\Models\Repository;

use App\Models\NotificationBlast;
use App\Models\Traits\JsGridTrait;

class NotificationBlastRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(NotificationBlast $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request, $type = null)
    {
        $query = $this->getQuery()->latest();

        if ($type) {
            $query = $query->where('type', $type);
        }

        if ($request->title) {
            $query = $query->where('title', "LIKE", "%$request->title%");
        }

        if ($request->body) {
            $query = $query->where('body', "LIKE", "%$request->body%");
        }

        if ($request->remarks) {
            $query = $query->where('remarks', "LIKE", "%$request->remarks%");
        }

        if ($request->sent_by) {
            $query = $query->where('sent_by', $request->sent_by);
        }

        if ($request->sortField) {
            $query = $query->orderBy($request->sortField, $request->sortOrder);
        }

        $query = $query->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }
}