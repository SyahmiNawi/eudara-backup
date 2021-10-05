<?php

namespace App\Http\Controllers;

use App\Jobs\TestEmailJob;
use App\Mail\TestEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class TestController extends Controller
{
    public function index()
    {
    	return view('tester.index');
    }

    public function send(Request $request)
    {
    	Mail::queue(new TestEmail($request->email, $request->content));

    	return redirect()->route('test.index')->withMessage('Email Sent');
    }
}
