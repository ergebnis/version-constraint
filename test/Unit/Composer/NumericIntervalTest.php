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
use Ergebnis\VersionConstraint\Test;
use PHPUnit\Framework;

/**
 * @covers \Ergebnis\VersionConstraint\Composer\NumericInterval
 *
 * @uses \Ergebnis\VersionConstraint\Composer\Bound
 * @uses \Ergebnis\VersionConstraint\Composer\BoundOperator
 * @uses \Ergebnis\VersionConstraint\Composer\NormalizedVersion
 */
final class NumericIntervalTest extends Framework\TestCase
{
    use Test\Util\Helper;

    public function testCreateReturnsNumericInterval(): void
    {
        $faker = self::faker();

        $start = Composer\Bound::create(
            Composer\BoundOperator::fromString('>='),
            Composer\NormalizedVersion::fromString($faker->numerify('1.#.#.#')),
        );

        $end = Composer\Bound::create(
            Composer\BoundOperator::fromString('<'),
            Composer\NormalizedVersion::fromString($faker->numerify('2.#.#.#')),
        );

        $interval = Composer\NumericInterval::create(
            $start,
            $end,
        );

        self::assertSame($start, $interval->start());
        self::assertSame($end, $interval->end());
    }

    public function testAnyReturnsNumericInterval(): void
    {
        $interval = Composer\NumericInterval::any();

        self::assertEquals(Composer\Bound::zero(), $interval->start());
        self::assertEquals(Composer\Bound::positiveInfinity(), $interval->end());
    }

    public function testEqualsReturnsFalseWhenStartIsDifferent(): void
    {
        $faker = self::faker();

        $end = Composer\Bound::create(
            Composer\BoundOperator::fromString('<'),
            Composer\NormalizedVersion::fromString($faker->numerify('2.#.#.#')),
        );

        $one = Composer\NumericInterval::create(
            Composer\Bound::create(
                Composer\BoundOperator::fromString('>='),
                Composer\NormalizedVersion::fromString($faker->unique()->numerify('1.#.#.#')),
            ),
            $end,
        );

        $two = Composer\NumericInterval::create(
            Composer\Bound::create(
                Composer\BoundOperator::fromString('>='),
                Composer\NormalizedVersion::fromString($faker->unique()->numerify('1.#.#.#')),
            ),
            $end,
        );

        self::assertFalse($one->equals($two));
    }

    public function testEqualsReturnsFalseWhenEndIsDifferent(): void
    {
        $faker = self::faker();

        $start = Composer\Bound::create(
            Composer\BoundOperator::fromString('>='),
            Composer\NormalizedVersion::fromString($faker->numerify('1.#.#.#')),
        );

        $one = Composer\NumericInterval::create(
            $start,
            Composer\Bound::create(
                Composer\BoundOperator::fromString('<'),
                Composer\NormalizedVersion::fromString($faker->unique()->numerify('2.#.#.#')),
            ),
        );

        $two = Composer\NumericInterval::create(
            $start,
            Composer\Bound::create(
                Composer\BoundOperator::fromString('<'),
                Composer\NormalizedVersion::fromString($faker->unique()->numerify('2.#.#.#')),
            ),
        );

        self::assertFalse($one->equals($two));
    }

    public function testEqualsReturnsTrueWhenStartAndEndAreSame(): void
    {
        $faker = self::faker();

        $start = $faker->numerify('1.#.#.#');
        $end = $faker->numerify('2.#.#.#');

        $one = Composer\NumericInterval::create(
            Composer\Bound::create(
                Composer\BoundOperator::fromString('>='),
                Composer\NormalizedVersion::fromString($start),
            ),
            Composer\Bound::create(
                Composer\BoundOperator::fromString('<'),
                Composer\NormalizedVersion::fromString($end),
            ),
        );

        $two = Composer\NumericInterval::create(
            Composer\Bound::create(
                Composer\BoundOperator::fromString('>='),
                Composer\NormalizedVersion::fromString($start),
            ),
            Composer\Bound::create(
                Composer\BoundOperator::fromString('<'),
                Composer\NormalizedVersion::fromString($end),
            ),
        );

        self::assertTrue($one->equals($two));
    }
}
