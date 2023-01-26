<?php


namespace App\Models\Repository;

use App\Models\PDFSheet;
use App\Models\Traits\JsGridTrait;

class PdfRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(PDFSheet $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery();

        if ($request->description) {
            $query = $query->where('description', "LIKE", "%$request->description%");
        }

        if ($request->doc_path) {
            $query = $query->where('doc_path', "LIKE", "%$request->doc_path%");
        }

        $query = $query->orderBy('created_at', 'desc')->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }
}
