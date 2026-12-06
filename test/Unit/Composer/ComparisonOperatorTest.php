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
 * @covers \Ergebnis\VersionConstraint\Composer\ComparisonOperator
 *
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidComparisonOperator
 */
final class ComparisonOperatorTest extends Framework\TestCase
{
    /**
     * @dataProvider provideValueThatIsNotAComparisonOperator
     */
    public function testFromStringThrowsInvalidComparisonOperatorWhenValueIsNotAComparisonOperator(string $value): void
    {
        $this->expectException(Composer\InvalidComparisonOperator::class);

        Composer\ComparisonOperator::fromString($value);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsNotAComparisonOperator(): iterable
    {
        $values = [
            'caret' => '^',
            'equal-equal-equal' => '===',
            'equal-with-leading-whitespace' => ' =',
            'equal-with-trailing-whitespace' => '= ',
            'greater-than-greater-than' => '>>',
            'less-than-less-than' => '<<',
            'not' => '!',
            'tilde' => '~',
            'whitespace' => ' ',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideValueThatIsAComparisonOperator
     */
    public function testFromStringReturnsComparisonOperatorWhenValueIsAComparisonOperator(string $value): void
    {
        $operator = Composer\ComparisonOperator::fromString($value);

        self::assertSame($value, $operator->toString());
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsAComparisonOperator(): iterable
    {
        $values = [
            'empty' => '',
            'equal' => '=',
            'equal-equal' => '==',
            'greater-than' => '>',
            'greater-than-or-equal' => '>=',
            'less-than' => '<',
            'less-than-greater-than' => '<>',
            'less-than-or-equal' => '<=',
            'not-equal' => '!=',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }
}
