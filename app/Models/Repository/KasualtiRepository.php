<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\Kasualti;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class KasualtiRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(Kasualti $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request, $id)
    {
        $query = $this->getQuery();

        if ($request->nama) {
            $query = $query->where('nama', "LIKE", "%$request->nama%");
        }
        
        if ($request->no_kp) {
            $query = $query->where('no_kp', "LIKE", "%$request->no_kp%");
        }

        if ($request->bangsa) {
            $query = $query->where('bangsa', "LIKE", "%$request->bangsa%");
        }

        if ($request->jantina) {
            $query = $query->where('jantina', "LIKE", "%$request->jantina%");
        }

        if ($request->berat) {
            $query = $query->where('berat', "LIKE", "%$request->berat%");
        }

        if ($request->keadaan) {
            $query = $query->where('keadaan', "LIKE", "%$request->keadaan%");
        }

        $query = $query->where('permohonan_id', $id)->orderBy('created_at', 'desc')->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }
}
