<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\Permohonan;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class PermohonanRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(Permohonan $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery()->with('penugasan', 'agensi', 'negeri', 'pemohon', 'lokasi');

        if ($request->agensi_id) {
            $query = $query->where('agensi_id', $request->agensi_id);
        }

        if ($request->tarikh_penugasan) {
            $query = $query->where('tarikh_penugasan', "LIKE", "%$request->tarikh_penugasan%");
        }

        if ($request->lokasi) {
            $query = $query->where('lokasi', "LIKE", "%$request->lokasi%");
        }

        if ($request->ketegori_penugasan) {
            $query = $query->where('ketegori_penugasan', "LIKE", "%$request->ketegori_penugasan%");
        }

        if ($request->penugasan) {
            $query = $query->where('penugasan', "LIKE", "%$request->penugasan%");
        }

        if ($request->status) {
            $query = $query->where('status', $request->status);
        }

        $query = $query->orderBy('created_at', 'desc')->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }


}
