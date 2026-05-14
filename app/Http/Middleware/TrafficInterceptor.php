<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Cache;


class TrafficInterceptor
{
    protected $ip = null;


    public function handle(Request $request, Closure $next): Response
    {
		/*if(!in_array($this->ip($request), ['195.191.127.243', '185.53.76.74', '176.36.63.168','185.123.53.6', '127.0.0.1', '194.28.100.142'])){
			abort(403);
		}*/
        $response = $next($request);

        return $response;
    }

    protected function ip(Request $request)
    {
        $ip = $request->ip();

        return $ip;
    }
}
