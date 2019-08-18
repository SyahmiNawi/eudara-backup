<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\Gred;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class GredRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(Gred $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery();

        if ($request->kod) {
            $query = $query->where('kod', "LIKE", "%$request->kod%");
        }

        $query = $query->orderBy('created_at', 'desc')->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }
}
