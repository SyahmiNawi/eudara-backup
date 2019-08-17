<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Repository\RoleRepository;
use App\Models\Repository\ErrorLogRepository;

class AjaxController extends Controller
{
    protected $role;
    protected $error_history;

    public function __construct( RoleRepository $roleRepository,  ErrorLogRepository $errorLogRepository) 
    {
        $this->role = $roleRepository;
        $this->error_history = $errorLogRepository;    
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

    public function clearErrorLog(Request $request)
    {
        if ($request->wantsJson()) {
            cms_activity('Clear All Error Log', 'error log');
            $this->error_history->getQuery()->truncate();
            return response()->success();
        }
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
