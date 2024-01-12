<?php


namespace App\Models\Repository;

use App\Models\Maintenance;
use Carbon\Carbon;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MaintenanceRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(Maintenance $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery()->with(['created_by', 'date_estimate'=> function ($query) {
            $query->orderBy('id', 'desc');
        }]);

        if ($request->pesawat_id) {
            $query = $query->where('pesawat_id', $request->pesawat_id);
        }

        if ($request->current_hours) {
            $query = $query->where('current_hours', $request->current_hours);
        }

        if ($request->work_order) {
            $query = $query->where('work_order', $request->work_order);
        }

        if ($request->work_type != null) {
            $query = $query->where('work_type', $request->work_type);
        }

        if ($request->status != null) {
            $query = $query->where('status', $request->status);
        }

        if ($request->schedule_maintenance) {
            $query = $query->where('schedule_maintenance', $request->schedule_maintenance);
        }

        if ($request->description) {
            $query = $query->where('description', $request->description);
        }

        if ($request->man_hours) {
            $query = $query->where('man_hours', $request->man_hours);
        }

        if ($request->counting) {
            $query = $query->where(DB::raw('DATEDIFF(CAST(date_out AS DATE), CAST(date_in AS DATE))'), '=', $request->counting);
        }

        if ($request->date_in) {
            $query = $this->jsGridDateFilter($query, $request, 'date_in');
        }

        if ($request->date_out) {
            $query = $this->jsGridDateFilter($query, $request, 'date_out');
        }

        if ($request->date_estimated) {
            $query = $this->jsGridDateFilter($query, $request, 'date_estimated');
        }

        if($request->sortField && $request->sortOrder) {
            $query = $query->orderBy($request->sortField, $request->sortOrder);
        } else {
            $query = $query->orderBy('status', 'desc')->orderBy('created_at', 'desc');
        }

        $query = $query->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }
}
