<?php

declare(strict_types=1);

namespace Highlight\Tests\Unit\SDK\Laravel;

use DateTimeImmutable;
use Highlight\SDK\Common\HighlightOptions;
use Highlight\SDK\Highlight;
use Highlight\SDK\Laravel\HighlightLogHandler;
use Monolog\Level;
use Monolog\LogRecord;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class HighlightLogHandlerTest extends TestCase
{
    private HighlightLogHandler $handler;

    protected function setUp(): void
    {
        Highlight::initWithOptions(HighlightOptions::builder('test-project')->build());
        $this->handler = new HighlightLogHandler();
    }

    protected function tearDown(): void
    {
        $reflectionClass = new ReflectionClass(Highlight::class);
        $highlightProperty = $reflectionClass->getProperty('highlight');
        $highlightProperty->setAccessible(true);
        $highlightProperty->setValue(null);
    }

    public function test_it_forwards_a_log_record_without_throwing(): void
    {
        // Highlight::captureRecordFromBuilder() would throw
        // HighlightIllegalStateException if the handler failed to build a
        // valid record, or hadn't checked Highlight::isInitialized() first.
        $this->handler->handle(new LogRecord(
            datetime: new DateTimeImmutable(),
            channel: 'app',
            level: Level::Warning,
            message: 'disk usage high',
            context: ['disk' => '/dev/sda1'],
        ));

        self::assertTrue(true);
    }

    public function test_it_does_nothing_when_highlight_is_not_initialized(): void
    {
        $reflectionClass = new ReflectionClass(Highlight::class);
        $highlightProperty = $reflectionClass->getProperty('highlight');
        $highlightProperty->setAccessible(true);
        $highlightProperty->setValue(null);

        // Would throw HighlightIllegalStateException if the handler tried
        // to capture anyway instead of returning early.
        $this->handler->handle(new LogRecord(
            datetime: new DateTimeImmutable(),
            channel: 'app',
            level: Level::Info,
            message: 'should be dropped',
        ));

        self::assertFalse(Highlight::isInitialized());
    }
}
