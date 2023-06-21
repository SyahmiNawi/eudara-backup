<?php

namespace App\Models\Repository;

use App\Models\Permission;
use App\Models\Role;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\DB;

class RoleRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(Role $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery();

        if ($request->name) {
            $query = $query->where('name', "LIKE", "%$request->name%");
        }

        if ($request->display_name) {
            $query = $query->where('display_name', "LIKE", "%$request->display_name%");
        }

        if ($request->sortField) {
            $query = $query->orderBy($request->sortField, $request->sortOrder);
        }

        $query = $query->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }

    public function getPermission()
    {
        $permission = Permission::orderBy('category')->orderBy('subcategory')->get();
        return $permission;
    }

    public function getCurrentPermission($id)
    {
        $permission = DB::table('permission_role')->select('permission_id')->where('role_id', $id)->get();
        return $permission;
    }

    public function getRole()
    {
        $roles = Role::pluck('display_name', 'id');
        return $roles;
    }

    public function getCurrentRole($id)
    {
        $user_role = DB::table('role_user')->where('user_id', $id)->first();
        if (isset($user_role)) {
            $role = Role::where('id', $user_role->role_id)->first();
            return $role;
        }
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
                'Id' => $dt->name,
                'Name' => $dt->display_name
            ];
        }

        return $jsCat;
    }
}
