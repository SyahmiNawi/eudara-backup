<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\CmsActivity;
use Illuminate\Support\Str;

class Log
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if(!$request->wantsJson()) {

            $action = null;

            if (request()->getMethod() == 'DELETE') {
                $action = "Data Action : ".(request()->route('id'));
            }

            if (request()->getMethod() == 'PATCH') {
                $action = "Data Action : ".(request()->route('id'));
            }

            $activity = [
                'fingerprint' => Str::random(120),
                'user_id' => auth()->user()->id ?? null,
                'cms_url' => request()->fullUrl(),
                'http_method' => request()->getMethod(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'cms_module' => $module ?? distinguishCMSType(),
                'action' => $action,
                'request_header' => json_encode(request()->headers->all()),
                'request_body' => json_encode($request)
            ];

            CmsActivity::insert($activity);
        //    dd(request()->method());
        }
        return $next($request);
    }
}
