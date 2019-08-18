<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Repository\RoleRepository;

class AjaxController extends Controller
{
    protected $role;
    protected $error_history;

    public function __construct( RoleRepository $roleRepository) 
    {
        $this->role = $roleRepository;
    }

    public function getRoleList()
    {
        return response()->json($this->role->getRole());
    }

    public function getCurrentRole($id)
    {
        return response()->json($this->role->getCurrentRole($id));
    }

    public function getPermissionList()
    {
        return response()->json($this->role->getPermission());
    }
    public function getCurrentPermissionList($id)
    {
        return response()->json($this->role->getCurrentPermission($id));
    }

    public function convertCronToString(Request $request)
    {
        try {
            return response()->json([
                'status' => true,
                'value' => CronDecryptor::fromCronString($request->cron)->asNaturalLanguage()
            ], 200);
        } catch (\Exception $e) {
            return response()->error($e);
        }
    }
}
