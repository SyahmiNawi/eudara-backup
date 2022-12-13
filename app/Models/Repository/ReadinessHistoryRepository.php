<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\Readiness;
use App\Models\ReadinessHistory;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class ReadinessHistoryRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(ReadinessHistory $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery()->with('updated_pegawai');

        if ($request->pengkalan_id) {
            $query = $query->where('pengkalan_id', $request->pengkalan_id);
        }

        if ($request->kesiapsiagaan) {
            $query = $query->where('kesiapsiagaan', "LIKE", "%$request->kesiapsiagaan%");
        }

        if ($request->remarks) {
            $query = $query->where('remarks', "LIKE", "%$request->remarks%");
        }

        $query = $query->orderBy('created_at', 'desc')->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }
}
