<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\DroneStatusHistory;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class DroneStatusHistoryRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(DroneStatusHistory $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery()->with('updatedBy', 'drone');

        if ($request->pesawat_id) {
            $query = $query->where('drone_id', $request->pesawat_id);
        }

        if ($request->drone_status_id) {
            $query = $query->where('drone_status_id', $request->drone_status_id);
        }

        if ($request->status != null) {
            $query = $query->where('status', $request->status);
        }

        if ($request->description) {
            $query = $query->where('description', "LIKE", "%$request->description%");
        }

        if ($request->updated_at) {
            $query = $this->jsGridDateFilter($query, $request, 'updated_at');
        }

        $query = $query->orderBy('created_at', 'desc')->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }
}
