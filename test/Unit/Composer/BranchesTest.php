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
 *
 * @uses \Ergebnis\VersionConstraint\Composer\Branch
 */
final class BranchesTest extends Framework\TestCase
{
    use Test\Util\Helper;

    public function testIncludingReturnsBranchesWithUniqueValues(): void
    {
        $faker = self::faker();

        $branchOne = Composer\Branch::fromString(\sprintf(
            'dev-%s',
            $faker->unique()->word(),
        ));

        $branchTwo = Composer\Branch::fromString(\sprintf(
            'dev-%s',
            $faker->unique()->word(),
        ));

        $branches = Composer\Branches::including(
            $branchOne,
            Composer\Branch::fromString($branchOne->toString()),
            $branchTwo,
        );

        $expected = [
            $branchOne,
            $branchTwo,
        ];

        self::assertEquals($expected, $branches->values());
        self::assertFalse($branches->isExclusive());
    }

    public function testExcludingReturnsBranchesWithUniqueValues(): void
    {
        $faker = self::faker();

        $branchOne = Composer\Branch::fromString(\sprintf(
            'dev-%s',
            $faker->unique()->word(),
        ));

        $branchTwo = Composer\Branch::fromString(\sprintf(
            'dev-%s',
            $faker->unique()->word(),
        ));

        $branches = Composer\Branches::excluding(
            $branchOne,
            Composer\Branch::fromString($branchOne->toString()),
            $branchTwo,
        );

        $expected = [
            $branchOne,
            $branchTwo,
        ];

        self::assertEquals($expected, $branches->values());
        self::assertTrue($branches->isExclusive());
    }

    public function testAnyReturnsBranchesExcludingNothing(): void
    {
        $branches = Composer\Branches::any();

        self::assertSame([], $branches->values());
        self::assertTrue($branches->isExclusive());
    }

    public function testNoneReturnsBranchesIncludingNothing(): void
    {
        $branches = Composer\Branches::none();

        self::assertSame([], $branches->values());
        self::assertFalse($branches->isExclusive());
    }

    public function testEqualsReturnsFalseWhenOneIsExclusiveAndOtherIsNot(): void
    {
        $branch = Composer\Branch::fromString(\sprintf(
            'dev-%s',
            self::faker()->word(),
        ));

        $one = Composer\Branches::including($branch);
        $two = Composer\Branches::excluding($branch);

        self::assertFalse($one->equals($two));
    }

    public function testEqualsReturnsFalseWhenOtherHasMoreValues(): void
    {
        $faker = self::faker();

        $branchOne = Composer\Branch::fromString(\sprintf(
            'dev-%s',
            $faker->unique()->word(),
        ));

        $branchTwo = Composer\Branch::fromString(\sprintf(
            'dev-%s',
            $faker->unique()->word(),
        ));

        $one = Composer\Branches::including($branchOne);

        $two = Composer\Branches::including(
            $branchOne,
            $branchTwo,
        );

        self::assertFalse($one->equals($two));
    }

    public function testEqualsReturnsFalseWhenValuesAreDifferent(): void
    {
        $faker = self::faker();

        $branchOne = Composer\Branch::fromString(\sprintf(
            'dev-%s',
            $faker->unique()->word(),
        ));

        $branchTwo = Composer\Branch::fromString(\sprintf(
            'dev-%s',
            $faker->unique()->word(),
        ));

        $one = Composer\Branches::including($branchOne);
        $two = Composer\Branches::including($branchTwo);

        self::assertFalse($one->equals($two));
    }

    public function testEqualsReturnsTrueWhenValuesAreSameInDifferentOrder(): void
    {
        $faker = self::faker();

        $branchOne = Composer\Branch::fromString(\sprintf(
            'dev-%s',
            $faker->unique()->word(),
        ));

        $branchTwo = Composer\Branch::fromString(\sprintf(
            'dev-%s',
            $faker->unique()->word(),
        ));

        $one = Composer\Branches::excluding(
            $branchOne,
            $branchTwo,
        );

        $two = Composer\Branches::excluding(
            Composer\Branch::fromString($branchTwo->toString()),
            Composer\Branch::fromString($branchOne->toString()),
        );

        self::assertTrue($one->equals($two));
    }
}
