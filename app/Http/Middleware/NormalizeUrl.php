<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\HttpFoundation\Response;

class NormalizeUrl
{
    /**
     * Handle an incoming request and enforce clean, canonical URLs for SEO:
     * - Strips trailing slashes on non-root paths (e.g. /about/ -> /about) with 301
     * - Strips index.php from paths (e.g. /index.php/about -> /about) with 301
     * - Fixes duplicate slashes (e.g. //about -> /about) with 301
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only normalize GET and HEAD requests to avoid interfering with POST/PUT/DELETE
        if (!in_array($request->method(), ['GET', 'HEAD'])) {
            return $next($request);
        }

        $rawUri = $request->server('REQUEST_URI', '');
        $path = $request->getPathInfo();
        $needsRedirect = false;

        // 1. Remove index.php from path
        if (preg_match('#^/index\.php(?:/(.*))?$#i', $path, $matches)) {
            $path = '/' . ($matches[1] ?? '');
            $needsRedirect = true;
        } elseif (str_contains($rawUri, '/index.php')) {
            $rawPath = parse_url($rawUri, PHP_URL_PATH) ?? '';
            if (preg_match('#^/index\.php(?:/(.*))?$#i', $rawPath, $matches)) {
                $path = '/' . ($matches[1] ?? '');
                $needsRedirect = true;
            }
        }

        // 2. Remove trailing slashes on non-root paths (e.g. /about/ -> /about)
        if ($path !== '/' && str_ends_with($path, '/')) {
            $path = rtrim($path, '/');
            $needsRedirect = true;
        }

        // 3. Remove duplicate slashes (e.g. //about -> /about)
        if (preg_match('#/{2,}#', $path)) {
            $path = preg_replace('#/{2,}#', '/', $path);
            $needsRedirect = true;
        }

        if ($needsRedirect) {
            $cleanPath = empty($path) ? '/' : $path;
            $newUrl = rtrim($request->getSchemeAndHttpHost(), '/') . $cleanPath;

            if ($queryString = $request->getQueryString()) {
                $newUrl .= '?' . $queryString;
            }

            return Redirect::to($newUrl, 301);
        }

        return $next($request);
    }
}
