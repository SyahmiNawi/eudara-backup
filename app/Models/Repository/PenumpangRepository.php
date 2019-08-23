<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\Penumpang;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class PenumpangRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(Penumpang $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery();

        if ($request->negeri) {
            $query = $query->where('negeri', "LIKE", "%$request->negeri%");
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
                'Name' => $dt->negeri
            ];
        }

        return $jsCat;
    }

    public function getSelectionField()
    {
        return $this->getQuery()->orderBy('id')->pluck('negeri', 'id')->toArray();
    }
}
