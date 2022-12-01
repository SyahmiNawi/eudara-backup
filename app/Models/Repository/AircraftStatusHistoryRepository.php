<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\AircraftStatusHistory;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class AircraftStatusHistoryRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(AircraftStatusHistory $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery()->with('updatedBy', 'pesawat');

        if ($request->pesawat_id) {
            $query = $query->where('pesawat_id', $request->pesawat_id);
        }

        if ($request->aircraft_status_id) {
            $query = $query->where('aircraft_status_id', $request->aircraft_status_id);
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
