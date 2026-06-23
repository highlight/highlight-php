<?php

declare(strict_types=1);

namespace Highlight\SDK\Framework\Laravel;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Highlight\SDK\Highlight;
use Highlight\SDK\Common\HighlightHeader;

class HighlightMiddleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        $sessionId = '';
        $requestId = '';

        $headerValue = $request->header(HighlightHeader::X_HIGHLIGHT_REQUEST);
        if ($headerValue !== null) {
            $header = HighlightHeader::parse($headerValue);
            if ($header !== null) {
                $sessionId = $header->sessionId();
                $requestId = $header->requestId();
            }
        }

        try {
            $response = $next($request);
        } catch (\Throwable $e) {
            if (Highlight::isInitialized()) {
                Highlight::recordException($e, $sessionId, $requestId);
            }
            throw $e;
        }

        return $response;
    }
}
