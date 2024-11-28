<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\Drones;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class DronesRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(Drones $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery();

        if ($request->nama_pesawat) {
            $query = $query->where('name', "LIKE", "%$request->name%");
        }

        if ($request->isy_panggilan) {
            $query = $query->where('isy_panggilan', "LIKE", "%$request->isy_panggilan%");
        }

        $query = $query->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }

    public function getJsGridCategory()
    {
        $data = $this->getQuery()->get();
        $jsCat = [];
        $jsCat[] = [
            'Id' => '',
            'Name' => null
        ];

        foreach ($data as $dt) {
            $jsCat[] = [
                'Id' => $dt->id,
                'Name' => $dt->name
            ];
        }

        return $jsCat;
    }

    public function getSelectionField()
    {
        return $this->getQuery()->orderBy('id')->pluck('name', 'id')->toArray();
    }
}
