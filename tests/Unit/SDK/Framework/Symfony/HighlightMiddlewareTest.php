<?php

declare(strict_types=1);

namespace Highlight\Tests\Unit\SDK\Framework\Symfony;

use PHPUnit\Framework\TestCase;
use Highlight\SDK\Framework\Symfony\HighlightMiddleware;
use Highlight\SDK\Framework\Symfony\HighlightLogHandler;

class HighlightMiddlewareTest extends TestCase
{
    public function test_middleware_subscribes_to_kernel_events(): void
    {
        $events = HighlightMiddleware::getSubscribedEvents();

        $this->assertArrayHasKey('kernel.request', $events);
        $this->assertArrayHasKey('kernel.exception', $events);
        $this->assertArrayHasKey('kernel.response', $events);
    }

    public function test_log_handler_can_be_instantiated(): void
    {
        $handler = new HighlightLogHandler();
        $this->assertInstanceOf(HighlightLogHandler::class, $handler);
    }
}
