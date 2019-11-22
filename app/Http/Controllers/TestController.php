<?php

namespace App\Http\Controllers;

use App\Jobs\TestEmailJob;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index()
    {
    	return view('tester.index');
    }

    public function send(Request $request)
    {
    	TestEmailJob::dispatch($request->email, $request->content);

    	return redirect()->route('test.index')->withMessage('Email Sent');
    }
}
