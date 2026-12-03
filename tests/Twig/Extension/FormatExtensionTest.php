<?php

namespace Smart\SonataBundle\Tests\Twig\Extension;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Smart\SonataBundle\Twig\Extension\FormatExtension;

/**
 * vendor/bin/simple-phpunit tests/Twig/Extension/FormatExtensionTest.php
 */
class FormatExtensionTest extends TestCase
{
    #[DataProvider('iso8601Provider')]
    public function testIsIso8601Datetime(array|string|null $value, bool $expected): void
    {
        $this->assertSame($expected, (new FormatExtension())->isIso8601Datetime($value));
    }

    public static function iso8601Provider(): iterable
    {
        return [
            'valid ATOM date' => ['2026-12-01T10:30:00+00:00', true],
            'date only' => ['2026-12-01', false],
            'non ATOM format' => ['2026-12-01 10:30:00', false],
            'invalid string' => ['not a date', false],
            'null' => [null, false],
            'empty string' => ['', false],
            'array' => [['2026-12-01T10:30:00+00:00'], false]
        ];
    }
}
