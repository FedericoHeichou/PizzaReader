<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Middleware\SetCacheHeaders;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GuestReaderCache {
    public function __construct(private SetCacheHeaders $cacheHeaders, private EnforceHtml $enforceHtml) {
    }

    public function handle(Request $request, Closure $next): Response {
        // Check presence, even if EncryptCookies replaced an invalid cookie value with null.
        if ($request->cookies->has(config('session.cookie'))) {
            $response = $next($request)->setPrivate();
            $response->headers->addCacheControlDirective('no-store');

            return $response;
        }

        if (!config('settings.cache_proxy_enabled')) {
            return $next($request);
        }

        $response = $this->cacheHeaders->handle(
            $request,
            fn (Request $request) => $this->enforceHtml->handle($request, $next),
            ['public' => true, 'max_age' => (int) config('settings.cache_proxy_max_age', 3600), 'etag' => true],
        );
        $response->setVary('Cookie', false);

        return $response;
    }
}
