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
 * @covers \Ergebnis\VersionConstraint\Composer\NumericIntervals
 *
 * @uses \Ergebnis\VersionConstraint\Composer\Bound
 * @uses \Ergebnis\VersionConstraint\Composer\BoundOperator
 * @uses \Ergebnis\VersionConstraint\Composer\NormalizedVersion
 * @uses \Ergebnis\VersionConstraint\Composer\NumericInterval
 */
final class NumericIntervalsTest extends Framework\TestCase
{
    public function testCreateReturnsNumericIntervals(): void
    {
        $values = [
            Composer\NumericInterval::create(
                Composer\Bound::zero(),
                Composer\Bound::create(
                    Composer\BoundOperator::fromString('<'),
                    Composer\NormalizedVersion::fromString('1.0.0.0'),
                ),
            ),
            Composer\NumericInterval::create(
                Composer\Bound::create(
                    Composer\BoundOperator::fromString('>='),
                    Composer\NormalizedVersion::fromString('2.0.0.0'),
                ),
                Composer\Bound::positiveInfinity(),
            ),
        ];

        $numericIntervals = Composer\NumericIntervals::create(...$values);

        self::assertSame($values, $numericIntervals->values());
    }

    public function testAnyReturnsNumericIntervalsWithIntervalCoveringEveryVersion(): void
    {
        $numericIntervals = Composer\NumericIntervals::any();

        $expected = [
            Composer\NumericInterval::any(),
        ];

        self::assertEquals($expected, $numericIntervals->values());
    }

    public function testNoneReturnsNumericIntervalsWithoutIntervals(): void
    {
        $numericIntervals = Composer\NumericIntervals::none();

        self::assertSame([], $numericIntervals->values());
    }

    public function testEqualsReturnsFalseWhenOtherHasMoreValues(): void
    {
        $one = Composer\NumericIntervals::create(Composer\NumericInterval::any());

        $two = Composer\NumericIntervals::create(
            Composer\NumericInterval::any(),
            Composer\NumericInterval::any(),
        );

        self::assertFalse($one->equals($two));
    }

    public function testEqualsReturnsFalseWhenValuesAreDifferent(): void
    {
        $one = Composer\NumericIntervals::create(Composer\NumericInterval::any());

        $two = Composer\NumericIntervals::create(Composer\NumericInterval::create(
            Composer\Bound::zero(),
            Composer\Bound::create(
                Composer\BoundOperator::fromString('<'),
                Composer\NormalizedVersion::fromString('1.0.0.0'),
            ),
        ));

        self::assertFalse($one->equals($two));
    }

    public function testEqualsReturnsTrueWhenValuesAreSame(): void
    {
        $one = Composer\NumericIntervals::create(
            Composer\NumericInterval::create(
                Composer\Bound::zero(),
                Composer\Bound::create(
                    Composer\BoundOperator::fromString('<'),
                    Composer\NormalizedVersion::fromString('1.0.0.0'),
                ),
            ),
            Composer\NumericInterval::any(),
        );

        $two = Composer\NumericIntervals::create(
            Composer\NumericInterval::create(
                Composer\Bound::zero(),
                Composer\Bound::create(
                    Composer\BoundOperator::fromString('<'),
                    Composer\NormalizedVersion::fromString('1.0.0.0'),
                ),
            ),
            Composer\NumericInterval::any(),
        );

        self::assertTrue($one->equals($two));
    }
}
