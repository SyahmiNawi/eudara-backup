<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\Agensi;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class AgensiRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(Agensi $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery();

        if ($request->nama) {
            $query = $query->where('nama', "LIKE", "%$request->nama%");
        }

        if ($request->option) {
            $query = $query->where('option', "LIKE", "%$request->option%");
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
                'Name' => $dt->nama
            ];
        }

        return $jsCat;
    }

    public function getSelectionField()
    {
        return $this->getQuery()->orderBy('id')->pluck('nama', 'id')->toArray();
    }
}
