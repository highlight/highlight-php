<?php

declare(strict_types=1);

namespace Highlight\Tests\Unit\SDK\Common;

use Highlight\SDK\Common\Priority;
use Highlight\SDK\Common\Severity;
use PHPUnit\Framework\TestCase;

class SeverityTest extends TestCase
{
    /**
     * Every factory method used to crash when called with fewer than both
     * arguments: passing no $text left it null (the constructor requires a
     * non-null string), and passing $text without $priority left $priority
     * null (the constructor requires a non-null Priority) because the
     * default was only ever applied in the "$text === null" branch.
     */
    public function test_factory_methods_do_not_require_both_arguments(): void
    {
        self::assertSame('DEBUG', Severity::debug()->text());
        self::assertSame('a message', Severity::warn('a message')->text());
        self::assertSame('another message', Severity::error('another message', Priority::HIGH())->text());
    }

    public function test_factory_methods_default_priority_to_low_regardless_of_text(): void
    {
        self::assertSame(Severity::info()->id(), Severity::info('custom text')->id());
    }

    public function test_id_reflects_the_severity_level(): void
    {
        self::assertSame(5, Severity::debug()->id());
        self::assertSame(9, Severity::info()->id());
        self::assertSame(13, Severity::warn()->id());
        self::assertSame(17, Severity::error()->id());
        self::assertSame(21, Severity::fatal()->id());
    }

    public function test_name_matches_the_severity_level(): void
    {
        self::assertSame('WARN', Severity::warn()->name());
        self::assertSame('ERROR', Severity::error()->name());
    }
}
