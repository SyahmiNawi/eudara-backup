<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\KategoriPengguna;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class KategoriPenggunaRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(KategoriPengguna $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery();

        if ($request->nama) {
            $query = $query->where('nama', "LIKE", "%$request->nama%");
        }

        $query = $query->orderBy('created_at', 'desc')->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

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
                'Name' => $dt->nama
            ];
        }

        return $jsCat;
    }
}
