<?php

namespace App\Http\Controllers;

use App\Models\Repository\ApiLogRepository;
use App\Models\Repository\ErrorLogRepository;
use App\Models\Repository\UserLogRepository;
use Illuminate\Http\Request;

class SystemLogController extends Controller
{
    protected $userLog;
    protected $errorLog;
    protected $apiLog;

    public function  __construct(UserLogRepository $logRepository, ErrorLogRepository $errorLogRepository, ApiLogRepository $apiLogRepository)
    {
        $this->userLog = $logRepository;
        $this->errorLog = $errorLogRepository;
        $this->apiLog = $apiLogRepository;
    }

    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->userLog->jsGrid($request);
        }

        return view('system.user.index');
    }

    public function error(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->errorLog->jsGrid($request);
        }

        return view('system.error.index');
    }

    public function api(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->apiLog->jsGrid($request);
        }

        return view('system.api.index');
    }

    private function log($subject)
    {
        cms_activity($subject, 'log');
    }
}
