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
 * @covers \Ergebnis\VersionConstraint\Composer\Intervals
 *
 * @uses \Ergebnis\VersionConstraint\Composer\Bound
 * @uses \Ergebnis\VersionConstraint\Composer\BoundOperator
 * @uses \Ergebnis\VersionConstraint\Composer\Branch
 * @uses \Ergebnis\VersionConstraint\Composer\Branches
 * @uses \Ergebnis\VersionConstraint\Composer\NormalizedVersion
 * @uses \Ergebnis\VersionConstraint\Composer\NumericInterval
 * @uses \Ergebnis\VersionConstraint\Composer\NumericIntervals
 */
final class IntervalsTest extends Framework\TestCase
{
    public function testCreateReturnsIntervals(): void
    {
        $numericIntervals = Composer\NumericIntervals::any();

        $branches = Composer\Branches::any();

        $intervals = Composer\Intervals::create(
            $numericIntervals,
            $branches,
        );

        self::assertSame($numericIntervals, $intervals->numericIntervals());
        self::assertSame($branches, $intervals->branches());
    }
}
