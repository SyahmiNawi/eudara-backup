<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\Pesawat;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class PesawatRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(Pesawat $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery();

        if ($request->nama_pesawat) {
            $query = $query->where('nama_pesawat', "LIKE", "%$request->nama_pesawat%");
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
                'Name' => $dt->nama_pesawat
            ];
        }

        return $jsCat;
    }

    public function getSelectionField()
    {
        return $this->getQuery()->orderBy('id')->pluck('nama_pesawat', 'id')->toArray();
    }
}
