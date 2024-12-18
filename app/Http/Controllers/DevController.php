<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DevController extends Controller
{
    public function index()
    {
        return view('layouts.v2.content_drone');
    }

    public function index2()
    {
        return view('layouts.v2.app_base');
    }
}
