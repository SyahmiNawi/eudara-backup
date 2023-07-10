<?php


namespace App\Models\Repository;

use App\Models\CalendarMaintenance;
use Carbon\Carbon;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class CalendarMaintenanceRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(CalendarMaintenance $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery();


        if ($request->name) {
            $query = $query->where('name', "LIKE", "%$request->nama%");
        }

        if ($request->pesawat_id) {
            $query = $query->where('pesawat_id', $request->pesawat_id);
        }

        $query = $query->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }

    public function getJsGridCategory()
    {
        $data = $this->getQuery()->get();
        $jsCat = [];

        foreach ($data as $dt) {
            $jsCat[] = [
                'Id' => $dt->id,
                'Name' => $dt->name
            ];
        }

        return $jsCat;
    }
}
