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
 * @covers \Ergebnis\VersionConstraint\Composer\SortDirection
 */
final class SortDirectionTest extends Framework\TestCase
{
    public function testEqualsReturnsFalseWhenValueIsDifferent(): void
    {
        $one = Composer\SortDirection::ascending();
        $two = Composer\SortDirection::descending();

        self::assertFalse($one->equals($two));
    }

    public function testEqualsReturnsTrueWhenValueIsSame(): void
    {
        $one = Composer\SortDirection::descending();
        $two = Composer\SortDirection::descending();

        self::assertTrue($one->equals($two));
    }
}
