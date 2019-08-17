<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\NotificationBlastRequest;
use App\Models\Repository\NotificationBlastRepository;

class NotificationBlastController extends Controller
{
    protected $notification;

    public function __construct(NotificationBlastRepository $repository)
    {
        $this->notification = $repository;
    }

    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->notification->jsGrid($request);
        }

        return view('notification.index');
    }

    public function store(NotificationBlastRequest $request)
    {
        $payload = [
            'title' => $request->title,
            'body' => $request->body,
            'type' => 'general',
            'remarks' => $request->remarks ? $request->remarks : null
        ];

        push_notification($payload);

        cms_activity('Send Notification - ' . $request->title, 'notification');
        $payload['sent_by'] = \Auth::user()->id;
        
        $notification = $this->notification->create($payload);

        return response()->success('Update Success');
    }
}
