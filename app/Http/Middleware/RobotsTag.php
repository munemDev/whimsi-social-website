<?php

namespace App\Http\Middleware;

use App\Services\Seo;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sends X-Robots-Tag on every web response. "noindex, follow" unless the
 * project owner has explicitly set SEO_INDEXING_ENABLED=true.
 */
class RobotsTag
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $response->headers->set('X-Robots-Tag', Seo::robots());

        return $response;
    }
}
