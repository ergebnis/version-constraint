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
 * @covers \Ergebnis\VersionConstraint\Composer\InlineAliasSeparator
 *
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidInlineAliasSeparator
 */
final class InlineAliasSeparatorTest extends Framework\TestCase
{
    /**
     * @dataProvider provideValueThatIsNotAnInlineAliasSeparator
     */
    public function testFromStringThrowsInvalidInlineAliasSeparatorWhenValueIsNotAnInlineAliasSeparator(string $value): void
    {
        $this->expectException(Composer\InvalidInlineAliasSeparator::class);

        Composer\InlineAliasSeparator::fromString($value);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsNotAnInlineAliasSeparator(): iterable
    {
        $values = [
            'as-without-leading-whitespace' => 'as ',
            'as-without-trailing-whitespace' => ' as',
            'as-without-whitespace' => 'as',
            'comma' => ' , ',
            'empty' => '',
            'hyphen' => ' - ',
            'uppercase-as' => ' AS ',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideValueThatIsAnInlineAliasSeparator
     */
    public function testFromStringReturnsInlineAliasSeparatorWhenValueIsAnInlineAliasSeparator(string $value): void
    {
        $separator = Composer\InlineAliasSeparator::fromString($value);

        self::assertSame($value, $separator->toString());
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsAnInlineAliasSeparator(): iterable
    {
        $values = [
            'as-with-one-space-before-and-after' => ' as ',
            'as-with-one-space-before-and-two-spaces-after' => ' as  ',
            'as-with-two-spaces-before-and-after' => '  as  ',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }
}
