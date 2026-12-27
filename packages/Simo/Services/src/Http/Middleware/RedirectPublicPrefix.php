<?php

namespace Simo\Services\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Canonical URLs never contain /public/ (Simo, 2026-12-27).
 *
 * The host document root is public_html and a root .htaccess rewrites
 * clean URLs into public/ internally, which also made every page
 * reachable a second time under /public/... with a /public/ canonical.
 * getRequestUri() is the original request URI, so it starts with
 * /public/ only for those external duplicate requests — clean URLs
 * rewritten internally keep their clean URI and pass through.
 */
class RedirectPublicPrefix
{
    public function handle(Request $request, Closure $next): Response
    {
        $uri = $request->getRequestUri();

        if (str_starts_with($uri, '/public/') || $uri === '/public') {
            $clean = substr($uri, strlen('/public')) ?: '/';

            return redirect($request->getSchemeAndHttpHost().$clean, 301);
        }

        return $next($request);
    }
}
