<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Repository\ActivityLogRepository;

class CmsActivityController extends Controller
{
    protected $cms;

    public function __construct(ActivityLogRepository $cms){
        $this->cms = $cms;
    }

    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->cms->jsGrid($request);
        }

        return view('log.v2.index');
    }
}
