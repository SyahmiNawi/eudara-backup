<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\Publication;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class PublicationRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(Publication $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery();

        if ($request->pesawat_id) {
            $query = $query->where('pesawat_id', $request->pesawat_id);
        }

        if ($request->name) {
            $query = $query->where('name', "LIKE", "%$request->name%");
        }

        if ($request->description) {
            $query = $query->where('description', "LIKE", "%$request->description%");
        }

        if ($request->doc_path) {
            $query = $query->where('doc_path', "LIKE", "%$request->doc_path%");
        }

        if ($request->type != null) {
            $query = $query->where('type', $request->type);
        }

        if ($request->status != null) {
            $query = $query->where('status', $request->status);
        }

        if ($request->date) {
            $query = $this->jsGridDateFilter($query, $request, 'date');
        }

        $query = $query->orderBy('created_at', 'desc')->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }
}
