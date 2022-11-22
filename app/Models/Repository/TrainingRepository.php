<?php


namespace App\Models\Repository;

use App\Models\Training;
use App\Models\Traits\JsGridTrait;

class TrainingRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(Training $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery()->with(
            'crews.user',
            'pesawat'
        );

        if ($request->pesawat_id) {
            $query = $query->where('pesawat_id', $request->pesawat_id);
        }


        if ($request->etd) {
            $query = $this->jsGridDateFilter($query, $request, 'etd');
        }

        if ($request->crew) {
            $query = $query->whereHas('crews.user', function ($query) use ($request) {
                $query->where('nama', "LIKE", "%$request->crew%");
            });
        }

        if ($request->route) {
            $query = $query->where('route', "LIKE", "%$request->route%");
        }

        if ($request->duration) {
            $query = $query->where('duration', "LIKE", "%$request->duration%");
        }


        if ($request->remarks) {
            $query = $query->where('remarks', "LIKE", "%$request->remarks%");
        }

        $query = $query->orderBy('created_at', 'desc')->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }
}
