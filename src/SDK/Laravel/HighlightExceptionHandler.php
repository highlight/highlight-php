<?php

declare(strict_types=1);

namespace Highlight\SDK\Laravel;

use Highlight\SDK\Highlight;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Exception handler decorator that reports exceptions to Highlight
 * while delegating all other behavior to Laravel's default handler.
 *
 * This is registered automatically by HighlightServiceProvider and
 * wraps the existing exception handler to capture errors with full
 * context (session ID, request ID from the X-Highlight-Request header).
 */
class HighlightExceptionHandler implements ExceptionHandler
{
    public function __construct(
        private readonly ExceptionHandler $fallbackHandler,
    ) {}

    public function report(Throwable $e): void
    {
        if (Highlight::isInitialized()) {
            $this->reportToHighlight($e);
        }

        $this->fallbackHandler->report($e);
    }

    public function shouldReport(Throwable $e): bool
    {
        return $this->fallbackHandler->shouldReport($e);
    }

    public function render($request, Throwable $e): Response
    {
        return $this->fallbackHandler->render($request, $e);
    }

    public function renderForConsole($output, Throwable $e): void
    {
        $this->fallbackHandler->renderForConsole($output, $e);
    }

    private function reportToHighlight(Throwable $e): void
    {
        $sessionId = null;
        $requestId = null;

        // Extract Highlight headers from the current request if available
        try {
            $request = request();
            if ($request !== null) {
                $headerValue = $request->header(Highlight::HIGHLIGHT_REQUEST_HEADER);
                if ($headerValue !== null) {
                    $parsed = Highlight::parseHeaders($headerValue);
                    $sessionId = $parsed['session_id'] ?: null;
                    $requestId = $parsed['request_id'] ?: null;
                }
            }
        } catch (\Throwable $ignored) {
            // If we can't get the request, just record without session context
        }

        try {
            Highlight::recordException($e, [
                'exception.source' => 'laravel.exception_handler',
            ], $sessionId, $requestId);
        } catch (\Throwable $ignored) {
            // Don't let Highlight errors interfere with the app's error handling
        }
    }
}
