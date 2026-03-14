<?php

declare(strict_types=1);

namespace Highlight\SDK\Laravel;

use Highlight\SDK\Highlight;
use Monolog\Handler\AbstractProcessingHandler;
use Monolog\Level;
use Monolog\LogRecord;

/**
 * Monolog handler that forwards log entries to Highlight.
 *
 * This handler integrates with Laravel's logging system (which uses Monolog)
 * to automatically send log messages to Highlight as structured log events.
 *
 * Usage in config/logging.php:
 *
 *     'channels' => [
 *         'highlight' => [
 *             'driver' => 'monolog',
 *             'handler' => \Highlight\SDK\Laravel\HighlightLogHandler::class,
 *             'handler_with' => [
 *                 'level' => \Monolog\Level::Info,
 *             ],
 *         ],
 *
 *         // Or add to the stack:
 *         'stack' => [
 *             'driver' => 'stack',
 *             'channels' => ['single', 'highlight'],
 *         ],
 *     ],
 */
class HighlightLogHandler extends AbstractProcessingHandler
{
    /**
     * Map Monolog levels to Highlight/OpenTelemetry severity strings.
     */
    private const LEVEL_MAP = [
        'DEBUG' => 'DEBUG',
        'INFO' => 'INFO',
        'NOTICE' => 'INFO',
        'WARNING' => 'WARN',
        'ERROR' => 'ERROR',
        'CRITICAL' => 'FATAL',
        'ALERT' => 'FATAL',
        'EMERGENCY' => 'FATAL',
    ];

    public function __construct(
        Level $level = Level::Debug,
        bool $bubble = true,
    ) {
        parent::__construct($level, $bubble);
    }

    protected function write(LogRecord $record): void
    {
        if (!Highlight::isInitialized()) {
            return;
        }

        $severity = self::LEVEL_MAP[$record->level->name] ?? 'INFO';
        $message = $record->formatted ?? (string) $record->message;

        $attributes = [];

        // Add Monolog context as attributes
        foreach ($record->context as $key => $value) {
            if (is_scalar($value) || is_null($value)) {
                $attributes["context.{$key}"] = (string) $value;
            } elseif (is_array($value)) {
                $attributes["context.{$key}"] = json_encode($value);
            }
        }

        // Add extra data
        foreach ($record->extra as $key => $value) {
            if (is_scalar($value) || is_null($value)) {
                $attributes["extra.{$key}"] = (string) $value;
            }
        }

        $attributes['log.channel'] = $record->channel;

        // Extract highlight session/request from context if present
        $sessionId = $record->context['highlight_session_id'] ?? null;
        $requestId = $record->context['highlight_request_id'] ?? null;

        // If an exception is in context, record it as an exception instead
        if (isset($record->context['exception']) && $record->context['exception'] instanceof \Throwable) {
            try {
                Highlight::recordException(
                    $record->context['exception'],
                    $attributes,
                    $sessionId,
                    $requestId,
                );
            } catch (\Throwable $ignored) {
                // Prevent infinite loops
            }
            return;
        }

        try {
            Highlight::recordLog(
                $severity,
                $message,
                $attributes,
                $sessionId,
                $requestId,
            );
        } catch (\Throwable $ignored) {
            // Prevent infinite loops
        }
    }
}
