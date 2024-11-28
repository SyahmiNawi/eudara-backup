<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\DroneLocation;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class DroneLocationRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(DroneLocation $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery()->with('drone', 'daerahs', 'negeri');

        if ($request->drone_id) {
            $query = $query->where('drone_id',$request->drone_id);
        }

        if ($request->daerah_id) {
            $query = $query->where('daerah_id', $request->daerah_id);
        }

        if ($request->negeri_id) {
            $query = $query->where('negeri_id', $request->negeri_id);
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


        if ($request->catatan) {
            $query = $query->where('catatan', "LIKE", "%$request->catatan%");
        }

        $query = $query->orderBy('created_at', 'desc')->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }
}
