<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\LandingPoint;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class LandingPointRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(LandingPoint $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery();

        if ($request->nama_lp) {
            $query = $query->where('nama_lp', "LIKE", "%$request->nama_lp%");
        }

        if ($request->daerah) {
            $query = $query->where('daerah', "LIKE", "%$request->daerah%");
        }

        if ($request->negeri_id) {
            $query = $query->where('negeri_id', "LIKE", "%$request->negeri_id%");
        }


        if ($request->latitud) {
            $query = $query->where('latitud', "LIKE", "%$request->latitud%");
        }

        if ($request->longitud) {
            $query = $query->where('longitud', "LIKE", "%$request->longitud%");
        }

        if ($request->latlong) {
            $query = $query->where((function ($q) use ($request) {
                $q->where('latitud', "LIKE", "%$request->latlong%")->orWhere('longitud', "LIKE", "%$request->latlong%");
            }));
        }

        if ($request->ketinggian) {
            $query = $query->where('ketinggian', "LIKE", "%$request->ketinggian%");
        }

        if ($request->condition != null) {
            $query = $query->where('condition', $request->condition);
        }

        if ($request->saiz) {
            $query = $query->where('saiz', "LIKE", "%$request->saiz%");
        }

        if ($request->catatan) {
            $query = $query->where('catatan', "LIKE", "%$request->catatan%");
        }

        $query = $query->orderBy('created_at', 'desc')->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }
}
