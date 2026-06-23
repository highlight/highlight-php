<?php

declare(strict_types=1);

namespace Highlight\SDK\Framework\Symfony;

use Monolog\Handler\AbstractProcessingHandler;
use Monolog\Level;
use Monolog\LogRecord;
use Highlight\SDK\Highlight;
use Highlight\SDK\Common\Severity;

class HighlightLogHandler extends AbstractProcessingHandler
{
    protected function write(LogRecord $record): void
    {
        if (!Highlight::isInitialized()) {
            return;
        }

        $severity = $this->mapSeverity($record->level);
        $message = $record->formatted ?? $record->message;

        $sessionId = $record->extra['highlight_session_id'] ?? null;
        $requestId = $record->extra['highlight_trace_id'] ?? null;

        Highlight::captureLogWithSessionAndRequest(
            $severity,
            $message,
            $sessionId,
            $requestId
        );
    }

    private function mapSeverity(Level $level): Severity
    {
        return match ($level) {
            Level::Debug => Severity::debug(),
            Level::Info => Severity::info(),
            Level::Notice => Severity::info(),
            Level::Warning => Severity::warn(),
            Level::Error => Severity::error(),
            Level::Critical => Severity::fatal(),
            Level::Alert => Severity::fatal(),
            Level::Emergency => Severity::fatal(),
            default => Severity::info(),
        };
    }
}
