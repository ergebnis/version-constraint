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
 * @covers \Ergebnis\VersionConstraint\Composer\Branches
 */
final class BranchesTest extends Framework\TestCase
{
    use Test\Util\Helper;

    public function testIncludingReturnsBranchesWithUniqueNames(): void
    {
        $faker = self::faker();

        $nameOne = \sprintf(
            'dev-%s',
            $faker->unique()->word(),
        );

        $nameTwo = \sprintf(
            'dev-%s',
            $faker->unique()->word(),
        );

        $branches = Composer\Branches::including(
            $nameOne,
            $nameOne,
            $nameTwo,
        );

        $expected = [
            $nameOne,
            $nameTwo,
        ];

        self::assertSame($expected, $branches->names());
        self::assertFalse($branches->isExclusive());
    }

    public function testExcludingReturnsBranchesWithUniqueNames(): void
    {
        $faker = self::faker();

        $nameOne = \sprintf(
            'dev-%s',
            $faker->unique()->word(),
        );

        $nameTwo = \sprintf(
            'dev-%s',
            $faker->unique()->word(),
        );

        $branches = Composer\Branches::excluding(
            $nameOne,
            $nameOne,
            $nameTwo,
        );

        $expected = [
            $nameOne,
            $nameTwo,
        ];

        self::assertSame($expected, $branches->names());
        self::assertTrue($branches->isExclusive());
    }

    public function testAnyReturnsBranchesExcludingNothing(): void
    {
        $branches = Composer\Branches::any();

        self::assertSame([], $branches->names());
        self::assertTrue($branches->isExclusive());
    }

    public function testNoneReturnsBranchesIncludingNothing(): void
    {
        $branches = Composer\Branches::none();

        self::assertSame([], $branches->names());
        self::assertFalse($branches->isExclusive());
    }
}
