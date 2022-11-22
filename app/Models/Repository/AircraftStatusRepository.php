<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\AircraftStatus;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class AircraftStatusRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(AircraftStatus $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery();

        if ($request->pesawat_id) {
            $query = $query->where('pesawat_id', $request->pesawat_id);
        }

        if ($request->status != null) {
            $query = $query->where('status', $request->status);
        }

        if ($request->description) {
            $query = $query->where('description', "LIKE", "%$request->description%");
        }

        $query = $query->orderBy('created_at', 'desc')->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }
}
