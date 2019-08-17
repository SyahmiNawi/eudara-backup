<?php

namespace App\Models\Repository;

use App\Models\Application;

class ApplicationRepository extends BaseRepository
{
    public function __construct(Application $model)
    {
        parent::__construct($model);
    }

    public function getLatestVersion($os)
    {
        $apps = $this->getQuery()->where('os_type', $os)->latest()->first();
        return $apps;
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery();

        if ($request->os_type) {
            $query = $query->where('os_type', "LIKE", "%$request->os_type%");
        }

        if ($request->app_package_name) {
            $query = $query->where('app_package_name', "LIKE", "%$request->app_package_name%");
        }

        if ($request->app_version) {
            $query = $query->where('app_version', "LIKE", "%$request->app_version%");
        }

        if ($request->update_type) {
            $query = $query->where('update_type', $request->update_type);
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
}
