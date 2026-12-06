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
 * @covers \Ergebnis\VersionConstraint\Composer\Interval
 *
 * @uses \Ergebnis\VersionConstraint\Composer\Bound
 * @uses \Ergebnis\VersionConstraint\Composer\BoundOperator
 * @uses \Ergebnis\VersionConstraint\Composer\NormalizedVersion
 */
final class IntervalTest extends Framework\TestCase
{
    use Test\Util\Helper;

    public function testCreateReturnsInterval(): void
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

        $interval = Composer\Interval::create(
            $start,
            $end,
        );

        self::assertSame($start, $interval->start());
        self::assertSame($end, $interval->end());
    }

    public function testAnyReturnsInterval(): void
    {
        $interval = Composer\Interval::any();

        self::assertEquals(Composer\Bound::zero(), $interval->start());
        self::assertEquals(Composer\Bound::positiveInfinity(), $interval->end());
    }
}
