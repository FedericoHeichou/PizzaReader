<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Container\Container;
use Illuminate\Http\Request;
use Illuminate\Routing\Pipeline;
use Illuminate\Routing\Router;
use Symfony\Component\HttpFoundation\Response;

class ReaderContext {
    public function __construct(private Router $router, private Container $container) {
    }

    public function handle(Request $request, Closure $next): Response {
        // Cached route definitions must not depend on an individual request's cookies.
        $group = $request->cookies->has(config('session.cookie')) ? 'web' : 'api';
        $middleware = $this->router->resolveMiddleware([$group], $request->route()->excludedMiddleware());

        return (new Pipeline($this->container))
            ->send($request)
            ->through($middleware)
            ->then($next);
    }
}
