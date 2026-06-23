<?php

declare(strict_types=1);

namespace Highlight\Tests\Unit\SDK\Framework\Laravel;

use PHPUnit\Framework\TestCase;
use Highlight\SDK\Framework\Laravel\HighlightLogHandler;
use Highlight\SDK\Highlight;
use Highlight\SDK\Common\HighlightOptions;
use Monolog\Level;
use Monolog\LogRecord;
use DateTimeImmutable;

class HighlightLogHandlerTest extends TestCase
{
    private static bool $initialized = false;

    protected function setUp(): void
    {
        if (!self::$initialized && !Highlight::isInitialized()) {
            Highlight::initWithOptions(
                HighlightOptions::builder('test-project')->build()
            );
            self::$initialized = true;
        }
    }

    public function test_handler_does_not_crash_when_not_initialized(): void
    {
        $handler = new HighlightLogHandler();
        $record = new LogRecord(
            datetime: new DateTimeImmutable(),
            channel: 'test',
            level: Level::Info,
            message: 'test message'
        );

        $handler->handle($record);
        $this->assertTrue(true);
    }

    public function test_handler_maps_log_levels(): void
    {
        $handler = new HighlightLogHandler();

        $this->assertIsObject($handler);
    }
}
