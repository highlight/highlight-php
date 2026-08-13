<?php

declare(strict_types=1);

namespace Highlight\SDK\Laravel;

use Highlight\SDK\Highlight;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Throwable;

/**
 * Decorates the application's bound ExceptionHandler so every reported
 * exception is also sent to Highlight, without replacing Laravel's own
 * error handling/rendering.
 */
final class HighlightExceptionHandler implements ExceptionHandler
{
    public function __construct(private readonly ExceptionHandler $inner)
    {
    }

    public function report(Throwable $e)
    {
        if ($this->inner->shouldReport($e)) {
            Highlight::captureException($e);
        }

        return $this->inner->report($e);
    }

    public function shouldReport(Throwable $e)
    {
        return $this->inner->shouldReport($e);
    }

    public function render($request, Throwable $e)
    {
        return $this->inner->render($request, $e);
    }

    public function renderForConsole($output, Throwable $e)
    {
        $this->inner->renderForConsole($output, $e);
    }
}
