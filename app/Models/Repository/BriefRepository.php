<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\Brief;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class BriefRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(Brief $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery()->with('tugas_pesawat.penugasan_pesawat.permohonan.penugasan');

        $query = $query->orderBy('created_at', 'desc')->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }
}
