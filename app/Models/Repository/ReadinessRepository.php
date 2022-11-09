<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\Readiness;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class ReadinessRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(Readiness $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery();

        if ($request->date) {
            $query = $this->jsGridDateFilter($query, $request, 'date');
        }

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
