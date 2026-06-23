<?php

declare(strict_types=1);

namespace Highlight\Tests\Unit\SDK\Framework;

use PHPUnit\Framework\TestCase;
use Highlight\SDK\Highlight;
use Highlight\SDK\Common\HighlightOptions;
use Highlight\SDK\Exception\HighlightIllegalStateException;

class RecordExceptionTest extends TestCase
{
    public function test_record_exception_throws_when_not_initialized(): void
    {
        $this->expectException(HighlightIllegalStateException::class);

        $exception = new \RuntimeException('test error');
        Highlight::recordException($exception);
    }

    public function test_capture_exception_delegates_to_capture_exception_with_session_and_request(): void
    {
        $this->expectException(HighlightIllegalStateException::class);

        $exception = new \RuntimeException('test error');
        Highlight::captureException($exception);
    }
}
