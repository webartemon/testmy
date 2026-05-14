<?php

namespace App\Http\Middleware;
use Closure;

class RedirectToNonWwwMiddleware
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

        if (substr($request->header('host'), 0, 4) === 'www.') {
            $nonWwwHost = substr($request->header('host'), 4);
            return redirect()->to($request->getScheme() . '://' . $nonWwwHost . $request->getRequestUri(), 301);
        }

        return $next($request);
    }
}
