<?php

declare(strict_types=1);

namespace Highlight\SDK\Laravel;

use Highlight\SDK\Common\Record\HighlightRecord;
use Highlight\SDK\Common\Severity;
use Highlight\SDK\Highlight;
use Monolog\Handler\AbstractProcessingHandler;
use Monolog\Level;
use Monolog\LogRecord as MonologLogRecord;

/**
 * Routes Laravel log records to Highlight. Registered by
 * HighlightServiceProvider as the 'highlight' log channel's handler.
 */
final class HighlightLogHandler extends AbstractProcessingHandler
{
    protected function write(MonologLogRecord $record): void
    {
        if (!Highlight::isInitialized()) {
            return;
        }

        $context = $record->context;
        $context['log.channel'] = $record->channel;
        $context['monolog.level'] = $record->level->getName();
        foreach ($record->extra as $key => $value) {
            $context["extra.{$key}"] = is_scalar($value) ? $value : json_encode($value);
        }

        $builder = HighlightRecord::log()
            ->severity($this->mapSeverity($record->level))
            ->message($record->message)
            ->timeOccurred($record->datetime)
            ->attributes(function ($attributes) use ($context) {
                foreach ($this->flattenScalars($context) as $key => $value) {
                    $attributes[$key] = $value;
                }
            });

        Highlight::captureRecordFromBuilder($builder);
    }

    private function mapSeverity(Level $level): Severity
    {
        // Severity::warn()/error()/etc only default their $priority argument
        // when $text is also omitted, so call them bare and keep the exact
        // Monolog level name as the "monolog.level" attribute instead.
        return match (true) {
            $level->value >= Level::Critical->value => Severity::fatal(),
            $level->value >= Level::Error->value => Severity::error(),
            $level->value >= Level::Warning->value => Severity::warn(),
            $level->value >= Level::Info->value => Severity::info(),
            default => Severity::debug(),
        };
    }

    /**
     * @param array<string, mixed> $context
     * @return array<string, bool|int|float|string>
     */
    private function flattenScalars(array $context): array
    {
        $flat = [];
        foreach ($context as $key => $value) {
            if (is_scalar($value)) {
                $flat[$key] = $value;
            } elseif ($value !== null) {
                $flat[$key] = json_encode($value) ?: (string) $value;
            }
        }

        return $flat;
    }
}
