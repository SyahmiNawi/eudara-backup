<?php
/**
 * Created by PhpStorm.
 * User: hafiq
 * Date: 19/07/2018
 * Time: 2:20 PM
 */

namespace App\Models\Repository;

use App\Models\ErrorActivity;
use App\Models\Traits\JsGridTrait;

class ErrorLogRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(ErrorActivity $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery()->latest();

        if ($request->error_line) {
            $query = $query->where('error_line', "LIKE", "%$request->error_line%");
        }

        if ($request->error_code) {
            $query = $query->where('error_code', "LIKE", "%$request->error_code%");
        }

        if ($request->error_message) {
            $query = $query->where('error_message', "LIKE", "%$request->error_message%");
        }

        if ($request->error_file) {
            $query = $query->where('error_file', "LIKE", "%$request->error_file%");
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