<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\Penumpang;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class PenumpangRepository extends BaseRepository
{
    use JsGridTrait;
    protected $kasualti;

    public function __construct(Penumpang $model, KasualtiRepository $kasualti)
    {
        parent::__construct($model);
        $this->kasualti = $kasualti;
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

        $query = $query->where('permohonan_id', $id)->orderBy('created_at', 'desc')->paginate(100);

        return $this->getData($query);
    }

    public function jsGridCombine($request, $id)
    {
        $query1 = $this->getQuery();

        $query1 = $query1->where('permohonan_id', $id)->orderBy('created_at', 'desc')->paginate(100);

        $query2 = $this->kasualti->getQuery();

        $query2 = $query2->where('permohonan_id', $id)->orderBy('created_at', 'desc')->paginate(100);

        $query = $query1->merge($query2);
        return $this->getDataCustom($query);
    }
}
