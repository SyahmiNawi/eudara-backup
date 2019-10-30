<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\LaporanDarat;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class LaporanDaratRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(LaporanDarat $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery()->with(
            'permohonan.penugasan', 
            'permohonan.agensi', 
            'permohonan.negeri', 
            'permohonan.pemohon', 
            'permohonan.lokasi'
        );

        $query = $query->orderBy('created_at', 'desc')->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }
}
