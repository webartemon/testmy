<?php

namespace App\Http\Middleware;

use Closure;

class SoftMinifyHtml
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        if (!str_contains($response->headers->get('Content-Type'), 'text/html')) {
            return $response;
        }

        $html = $response->getContent();

        preg_match_all('#<(pre|code|textarea)[^>]*>.*?</\1>#si', $html, $blocks);

        $placeholders = [];
        foreach ($blocks[0] as $i => $block) {
            $key = "%%BLOCK_$i%%";
            $placeholders[$key] = $block;
            $html = str_replace($block, $key, $html);
        }

        $html = str_replace("\t", "", $html);
        $html = preg_replace('/^[\s]+/m', '', $html);
        $html = preg_replace('/[\s]+$/m', '', $html);
        $html = preg_replace('/ {2,}/', ' ', $html);
        $html = preg_replace("/\n{3,}/", "\n\n", $html);

        foreach ($placeholders as $key => $block) {
            $html = str_replace($key, $block, $html);
        }

        $response->setContent($html);

        return $response;
    }
}
