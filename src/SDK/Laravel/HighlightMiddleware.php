<?php

declare(strict_types=1);

namespace Highlight\SDK\Laravel;

use Closure;
use Highlight\SDK\Highlight;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * HTTP middleware that wraps each request in a Highlight trace span.
 *
 * This middleware:
 * 1. Extracts the X-Highlight-Request header for session/request linking
 * 2. Creates a span for the full request lifecycle
 * 3. Records any unhandled exceptions to Highlight
 *
 * Register in app/Http/Kernel.php:
 *
 *     protected $middleware = [
 *         \Highlight\SDK\Laravel\HighlightMiddleware::class,
 *         // ...
 *     ];
 */
class HighlightMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Highlight::isInitialized()) {
            return $next($request);
        }

        $headerValue = $request->header(Highlight::HIGHLIGHT_REQUEST_HEADER);
        $parsed = Highlight::parseHeaders($headerValue);
        $sessionId = $parsed['session_id'] ?: null;
        $requestId = $parsed['request_id'] ?: null;

        $spanName = strtoupper($request->method()) . ' ' . $request->path();

        return Highlight::trace(
            $spanName,
            function () use ($next, $request) {
                return $next($request);
            },
            [
                'http.method' => $request->method(),
                'http.url' => $request->fullUrl(),
                'http.route' => $request->route()?->uri() ?? $request->path(),
                'http.user_agent' => $request->userAgent() ?? '',
                'http.client_ip' => $request->ip() ?? '',
            ],
            $sessionId,
            $requestId,
        );
    }
}
