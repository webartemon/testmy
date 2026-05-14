<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Cache;

class PageCache
{
    public function handle($request, Closure $next)
    {
        if((int)env('PAGE_CACHE') == 0){
            return $next($request);
        }

        $key = 'PageCache-' . md5($request->fullUrl());

        if (Cache::has($key)) {
            return response(Cache::get($key));
        }

        $response = $next($request);

        if ($request->isMethod('GET') && $response->getStatusCode() === 200) {
            Cache::put($key, $response->getContent(), now()->addSeconds((int)env('PAGE_CACHE')));
        }

        return $response;
    }
}
