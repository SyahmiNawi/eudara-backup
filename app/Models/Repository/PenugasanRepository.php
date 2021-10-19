<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\Penugasan;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class PenugasanRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(Penugasan $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery();

        if ($request->kategori_id) {
            $query = $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->nama_penugasan) {
            $query = $query->where('nama_penugasan', "LIKE", "%$request->nama_penugasan%");
        }

        if ($request->kod_penugasan) {
            $query = $query->where('kod_penugasan', "LIKE", "%$request->kod_penugasan%");
        }

        if ($request->active != '') {
            $query = $query->where('active', $request->active);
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
                'Name' => $dt->nama_penugasan
            ];
        }

        return $jsCat;
    }

    public function getSelectionField()
    {
        return $this->getQuery()->orderBy('id')->pluck('nama_penugasan', 'id')->toArray();
    }
}
