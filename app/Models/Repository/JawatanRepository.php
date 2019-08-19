<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\Jawatan;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class JawatanRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(Jawatan $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery();

        if ($request->kod) {
            $query = $query->where('kod', "LIKE", "%$request->kod%");
        }

        if ($request->nama) {
            $query = $query->where('nama', "LIKE", "%$request->nama%");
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
                'Name' => $dt->kod
            ];
        }

        return $jsCat;
    }
}
