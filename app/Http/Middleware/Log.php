<?php

namespace App\Http\Middleware;

use Closure;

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
        // if(!$request->wantsJson()) {
        //     cms_activity();
        // } else {
        //     if(request()->method() !== 'GET') {
        //         cms_activity();
        //     }
        // }
        if(request()->method() !== 'GET') {
            cms_activity();
        }

        return $next($request);
    }
}
