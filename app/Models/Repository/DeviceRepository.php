<?php

namespace App\Models\Repository;

use App\Models\Device;
use App\Models\Excel\DeviceReportExport;
use App\Models\Traits\JsGridTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DeviceRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(Device $model)
    {
        parent::__construct($model);
    }

    public function getByDayOfMonth($month)
    {
        return $this->getQuery()->selectRaw(\DB::raw("count(id) as count, DAY(created_at) as day"))
            ->whereMonth('created_at', $month)
            ->groupBy('day')
            ->pluck('count')
            ->toArray();
    }

    public function getOnlyActive()
    {
        return $this->getQuery()->where('active', true)->get();
    }

    public function getDevicePerType($start_date = null, $end_date = null)
    {
        $query = $this->getQuery();
        if ($start_date && $end_date) {
            $query = $query->whereBetween('created_at', [$start_date ." 00:00:00", $end_date." 23:59:59"]);
        }
        return $query->selectRaw(\DB::raw("os_type, count(id) as count"))->groupBy('os_type')->pluck('count', 'os_type');
    }

    public function getDevicePerTypeMonthly($year)
    {
        return $this->getQuery()
            ->selectRaw(\DB::raw("os_type, count(os_type) as count, MONTH(created_at) month"))
            ->whereYear('created_at', $year)
            ->groupBy('month', 'os_type')
            ->get();
    }

    public function getVersionsByOS($type = 'android', $version = null)
    {
        if (!$version) {
            return $this->getQuery()
                ->selectRaw(\DB::raw("os_version_base, count(id) as count"))
                ->where('os_type', $type)
                ->groupBy('os_version_base')
                ->pluck('count', 'os_version_base')
                ->sortKeys(SORT_NATURAL);
        } else {
            return $this->getQuery()
                ->selectRaw(\DB::raw("os_version, count(id) as count"))
                ->where('os_type', $type)
                ->where('os_version_base', $version)
                ->groupBy('os_version')
                ->pluck('count', 'os_version')
                ->sortKeys(SORT_NATURAL);
        }
    }

    public function findByDeviceId($device_id)
    {
        return $this->where('device_id', $device_id)->first();
    }

    public function findOrStoreData(Request $request, $device_id)
    {
        return $this->getQuery()->updateOrCreate([
            'device_id' => $device_id
        ], [
            'device_id' => $device_id,
            'os_type' => $request->os_type,
            'os_version' => $request->os_version,
            'os_version_base' => $this->splitVersion($request->os_version),
            'push_token' => $request->push_token,
            'apps_version' => $request->apps_version,
            'api_token' => hash('sha256', date('dmYHis')).hash('sha512', $device_id. str_random(150)),
        ]);
    }

    public function splitVersion($version)
    {
        return explode('.', $version)[0];
    }

    public function getVersionByOSChartistArray($type = 'android', $version = null)
    {
        $data = [];
        foreach ($this->getVersionsByOS($type, $version) as $key => $count) {
            $data['x_axis'][] = $key;
            $data['data'][] = [
                'value' => $count,
                'meta' => $key
            ];
        }

        return $data;
    }

    public function getDeviceNotificationList($device_id)
    {
        return $this->getQuery()->where('id', $device_id)->with(['notification' => function ($query) {
            $query->latest();
        }])->first();
    }

    public function getStatusNotificationOnly($device_id, $status = 0)
    {
        return $this->getQuery()->where('id', $device_id)->with(['notification' => function ($query) use ($status) {
            $query->latest()->where('read', $status);
        }])->first();
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery();

        if ($request->device_id) {
            $query = $query->where('device_id', "LIKE", "%$request->device_id%");
        }

        if ($request->os_type) {
            $query = $query->where('os_type', "LIKE", "%$request->os_type%");
        }

        if ($request->os_version) {
            $query = $query->where('os_version', "LIKE", "%$request->os_version%");
        }

        if ($request->updated_at) {
            $query = $this->jsGridDateFilter($query, $request, 'updated_at');
        }

        if ($request->active != "") {
            $query = $query->where('active', $request->active);
        }

        if ($request->sortField) {
            $query = $query->orderBy($request->sortField, $request->sortOrder);
        }

        $query = $query->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        $data['page'] = $query->currentPage();
        $data['total'] = $query->lastPage();
        $data['records'] = $query->total();
        $data['data'] = $query->items();

        return $data;
    }

    public function createReportExcel($result, $filename)
    {
        (new DeviceReportExport($result))->store($filename, 'report');
        return get_store_file($filename, 'report');
    }
}
