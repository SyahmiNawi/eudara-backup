<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\PenugasanKategori;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class PenugasanKategoriRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(PenugasanKategori $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery();

        if ($request->penugasan_kategori) {
            $query = $query->where('penugasan_kategori', "LIKE", "%$request->penugasan_kategori%");
        }

        if ($request->kod) {
            $query = $query->where('kod', "LIKE", "%$request->kod%");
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
                'Name' => $dt->penugasan_kategori
            ];
        }

        return $jsCat;
    }

    public function getSelectionField()
    {
        return $this->getQuery()->orderBy('id')->pluck('nama_penugasan', 'id')->toArray();
    }
}
