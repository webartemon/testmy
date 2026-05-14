<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AddTrailingSlash
{
    public function handle(Request $request, Closure $next)
    {

        if (!$request->isMethod('get')) {
            return $next($request);
        }

        if ($request->is('api/*') || pathinfo($request->getPathInfo(), PATHINFO_EXTENSION)) {
            return $next($request);
        }

        if (substr($request->getPathInfo(), -1) !== '/') {

            $newUrl = rtrim($request->getPathInfo(), '/') . '/';

            if ($request->getQueryString()) {
                $newUrl .= '?' . $request->getQueryString();
            }
            return redirect(url($newUrl).'/', 301);
        }

        return $next($request);

    }
}
