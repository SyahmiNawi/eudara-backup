<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainDashboardController extends Controller
{
    public function index(Request $request)
    {
        return view('main_dashboard.index');
    }
}
