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
 * @covers \Ergebnis\VersionConstraint\Composer\Comparison
 *
 * @uses \Ergebnis\VersionConstraint\Composer\ComparisonOperator
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidVersion
 * @uses \Ergebnis\VersionConstraint\Composer\Pattern
 * @uses \Ergebnis\VersionConstraint\Composer\Version
 */
final class ComparisonTest extends Framework\TestCase
{
    /**
     * @dataProvider provideValueThatIsNotAComparison
     */
    public function testFromStringThrowsInvalidVersionWhenValueIsNotAComparison(string $value): void
    {
        $this->expectException(Composer\InvalidVersion::class);

        Composer\Comparison::fromString($value);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsNotAComparison(): iterable
    {
        $values = [
            'empty' => '',
            'leading-whitespace-without-operator' => ' 1.0',
            'operator-only' => '>=',
            'operator-with-whitespace-only' => '>= ',
            'tab-without-operator' => "\t1.0",
            'trailing-new-line' => ">=1.0\n",
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideValueOperatorAndVersion
     */
    public function testFromStringReturnsComparisonWhenValueIsAComparison(
        string $value,
        Composer\ComparisonOperator $operator,
        Composer\Version $version
    ): void {
        $comparison = Composer\Comparison::fromString($value);

        self::assertSame($value, $comparison->toString());
        self::assertEquals($operator, $comparison->operator());
        self::assertEquals($version, $comparison->version());
    }

    /**
     * @return \Generator<string, array{0: string, 1: Composer\ComparisonOperator, 2: Composer\Version}>
     */
    public static function provideValueOperatorAndVersion(): iterable
    {
        $values = [
            'equal' => [
                '=1.0',
                Composer\ComparisonOperator::fromString('='),
                Composer\Version::fromString('1.0'),
            ],
            'equal-equal' => [
                '==1.0',
                Composer\ComparisonOperator::fromString('=='),
                Composer\Version::fromString('1.0'),
            ],
            'greater-than' => [
                '>1.0',
                Composer\ComparisonOperator::fromString('>'),
                Composer\Version::fromString('1.0'),
            ],
            'greater-than-or-equal-with-whitespace' => [
                ">= \t1.0",
                Composer\ComparisonOperator::fromString('>='),
                Composer\Version::fromString('1.0'),
            ],
            'less-than' => [
                '<1.0',
                Composer\ComparisonOperator::fromString('<'),
                Composer\Version::fromString('1.0'),
            ],
            'less-than-greater-than' => [
                '<>1.0',
                Composer\ComparisonOperator::fromString('<>'),
                Composer\Version::fromString('1.0'),
            ],
            'less-than-or-equal' => [
                '<=1.0',
                Composer\ComparisonOperator::fromString('<='),
                Composer\Version::fromString('1.0'),
            ],
            'not-equal' => [
                '!=1.0',
                Composer\ComparisonOperator::fromString('!='),
                Composer\Version::fromString('1.0'),
            ],
            'without-operator' => [
                '1.0',
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('1.0'),
            ],
        ];

        foreach ($values as $key => [$value, $operator, $version]) {
            yield $key => [
                $value,
                $operator,
                $version,
            ];
        }
    }
}
