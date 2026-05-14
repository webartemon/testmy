<?php

namespace App\Http\Middleware;

use Closure;
class TrimTrailingSlashes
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

        /*$uri = $request->getRequestUri();

        if ($uri !== '/' && preg_match('#//+#', $uri)) {

            $cleanedUri = preg_replace('#/+#', '/', $uri);

            if ($cleanedUri !== $uri) {
                return redirect($cleanedUri, 301);
            }
        }*/

        return $next($request);
    }
}
