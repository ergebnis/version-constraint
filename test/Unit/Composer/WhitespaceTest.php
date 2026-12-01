<?php

declare(strict_types=1);

/**
 * Copyright (c) 2023-2026 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/version-constraint
 */

namespace Ergebnis\VersionConstraint\Test\Unit\Composer;

use Ergebnis\VersionConstraint\Composer;
use PHPUnit\Framework;

/**
 * @covers \Ergebnis\VersionConstraint\Composer\Whitespace
 *
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidWhitespace
 */
final class WhitespaceTest extends Framework\TestCase
{
    /**
     * @dataProvider provideValueThatIsNotWhitespace
     */
    public function testFromStringThrowsInvalidWhitespaceWhenValueIsNotWhitespace(string $value): void
    {
        $this->expectException(Composer\InvalidWhitespace::class);

        Composer\Whitespace::fromString($value);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsNotWhitespace(): iterable
    {
        $values = [
            'form-feed' => "\f",
            'space-and-word' => ' foo ',
            'word' => 'foo',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideValueThatIsWhitespace
     */
    public function testFromStringReturnsWhitespaceWhenValueIsWhitespace(string $value): void
    {
        $whitespace = Composer\Whitespace::fromString($value);

        self::assertSame($value, $whitespace->toString());
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsWhitespace(): iterable
    {
        $values = [
            'carriage-return' => "\r",
            'empty' => '',
            'mixed' => " \t\n\r\0\x0B",
            'new-line' => "\n",
            'null-byte' => "\0",
            'space' => ' ',
            'spaces' => '   ',
            'tab' => "\t",
            'vertical-tab' => "\x0B",
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }
}
