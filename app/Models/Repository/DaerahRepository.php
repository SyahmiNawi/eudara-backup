<?php


namespace App\Models\Repository;

use App\Models\Daerah;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class DaerahRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(Daerah $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery();

        if ($request->negeri_id) {
            $query = $query->where('negeri_id', $request->negeri_id);
        }

        if ($request->daerah) {
            $query = $query->where('daerah', "LIKE", "%$request->daerah%");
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
                'Name' => $dt->daerah
            ];
        }

        return $jsCat;
    }

    public function getSelectionField()
    {
        return $this->getQuery()->orderBy('id')->pluck('daerah', 'id')->toArray();
    }
}
