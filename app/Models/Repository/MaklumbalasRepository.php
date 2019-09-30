<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\Maklumbalas;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class MaklumbalasRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(Maklumbalas $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery();

        $query = $query->orderBy('created_at', 'desc')->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }
}
