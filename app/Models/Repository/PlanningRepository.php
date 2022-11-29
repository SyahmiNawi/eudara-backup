<?php


namespace App\Models\Repository;

use App\Models\Planning;
use Carbon\Carbon;
use App\Models\Publication;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class PlanningRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(Planning $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery();

        if ($request->pesawat_id) {
            $query = $query->where('pesawat_id',$request->pesawat_id);
        }

        if ($request->name) {
            $query = $query->where('name', "LIKE", "%$request->name%");
        }

        if ($request->work_order) {
            $query = $query->where('work_order', "LIKE", "%$request->work_order%");
        }

        if ($request->work_package) {
            $query = $query->where('work_package', "LIKE", "%$request->work_package%");
        }

        if ($request->work_sheet) {
            $query = $query->where('work_sheet', "LIKE", "%$request->work_sheet%");
        }

        if ($request->part_report) {
            $query = $query->where('part_report', "LIKE", "%$request->part_report%");
        }

        if ($request->tools_report) {
            $query = $query->where('tools_report', "LIKE", "%$request->tools_report%");
        }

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
