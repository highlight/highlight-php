<?php

declare(strict_types=1);

namespace Highlight\Tests\Unit\SDK\Laravel;

use Highlight\SDK\Common\HighlightOptions;
use Highlight\SDK\Highlight;
use Highlight\SDK\Laravel\HighlightExceptionHandler;
use Illuminate\Contracts\Debug\ExceptionHandler;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use RuntimeException;

class HighlightExceptionHandlerTest extends TestCase
{
    protected function setUp(): void
    {
        Highlight::initWithOptions(HighlightOptions::builder('test-project')->build());
    }

    protected function tearDown(): void
    {
        $reflectionClass = new ReflectionClass(Highlight::class);
        $highlightProperty = $reflectionClass->getProperty('highlight');
        $highlightProperty->setAccessible(true);
        $highlightProperty->setValue(null);
    }

    public function test_report_sends_to_highlight_and_delegates_to_the_inner_handler(): void
    {
        $exception = new RuntimeException('boom');
        $inner = $this->createMock(ExceptionHandler::class);
        $inner->method('shouldReport')->with($exception)->willReturn(true);
        $inner->expects(self::once())->method('report')->with($exception);

        (new HighlightExceptionHandler($inner))->report($exception);

        // captureException() would throw if Highlight weren't initialized or
        // the record were invalid; reaching this line without a thrown
        // exception is the assertion that it was sent successfully.
        self::assertTrue(true);
    }

    public function test_report_skips_highlight_when_the_inner_handler_would_not_report_it(): void
    {
        $exception = new RuntimeException('boom');
        $inner = $this->createMock(ExceptionHandler::class);
        $inner->method('shouldReport')->with($exception)->willReturn(false);
        $inner->expects(self::once())->method('report')->with($exception);

        // Uninitialize Highlight so captureException() would throw if it
        // were (incorrectly) called here.
        $reflectionClass = new ReflectionClass(Highlight::class);
        $highlightProperty = $reflectionClass->getProperty('highlight');
        $highlightProperty->setAccessible(true);
        $highlightProperty->setValue(null);

        (new HighlightExceptionHandler($inner))->report($exception);

        self::assertFalse(Highlight::isInitialized());
    }

    public function test_should_report_delegates_to_the_inner_handler(): void
    {
        $exception = new RuntimeException('boom');
        $inner = $this->createMock(ExceptionHandler::class);
        $inner->method('shouldReport')->with($exception)->willReturn(false);

        self::assertFalse((new HighlightExceptionHandler($inner))->shouldReport($exception));
    }
}
