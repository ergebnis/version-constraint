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
 * @covers \Ergebnis\VersionConstraint\Composer\Bound
 *
 * @uses \Ergebnis\VersionConstraint\Composer\BoundOperator
 * @uses \Ergebnis\VersionConstraint\Composer\NormalizedVersion
 */
final class BoundTest extends Framework\TestCase
{
    use Test\Util\Helper;

    public function testCreateReturnsBound(): void
    {
        $operator = Composer\BoundOperator::fromString('<');
        $version = Composer\NormalizedVersion::fromString(self::faker()->numerify('#.#.#.#'));

        $bound = Composer\Bound::create(
            $operator,
            $version,
        );

        self::assertSame($operator, $bound->operator());
        self::assertSame($version, $bound->version());
    }

    public function testZeroReturnsBound(): void
    {
        $bound = Composer\Bound::zero();

        self::assertEquals(Composer\BoundOperator::fromString('>='), $bound->operator());
        self::assertEquals(Composer\NormalizedVersion::fromString('0.0.0.0-dev'), $bound->version());
    }

    public function testPositiveInfinityReturnsBound(): void
    {
        $bound = Composer\Bound::positiveInfinity();

        self::assertEquals(Composer\BoundOperator::fromString('<'), $bound->operator());

        $expectedVersion = Composer\NormalizedVersion::fromString(\sprintf(
            '%d.0.0.0',
            \PHP_INT_MAX,
        ));

        self::assertEquals($expectedVersion, $bound->version());
    }

    public function testEqualsReturnsFalseWhenOperatorIsDifferent(): void
    {
        $version = Composer\NormalizedVersion::fromString(self::faker()->numerify('#.#.#.#'));

        $one = Composer\Bound::create(
            Composer\BoundOperator::fromString('<'),
            $version,
        );

        $two = Composer\Bound::create(
            Composer\BoundOperator::fromString('>'),
            $version,
        );

        self::assertFalse($one->equals($two));
    }

    public function testEqualsReturnsFalseWhenVersionIsDifferent(): void
    {
        $faker = self::faker();

        $operator = Composer\BoundOperator::fromString('<');

        $one = Composer\Bound::create(
            $operator,
            Composer\NormalizedVersion::fromString($faker->unique()->numerify('#.#.#.#')),
        );

        $two = Composer\Bound::create(
            $operator,
            Composer\NormalizedVersion::fromString($faker->unique()->numerify('#.#.#.#')),
        );

        self::assertFalse($one->equals($two));
    }

    public function testEqualsReturnsTrueWhenOperatorAndVersionAreSame(): void
    {
        $version = self::faker()->numerify('#.#.#.#');

        $one = Composer\Bound::create(
            Composer\BoundOperator::fromString('<'),
            Composer\NormalizedVersion::fromString($version),
        );

        $two = Composer\Bound::create(
            Composer\BoundOperator::fromString('<'),
            Composer\NormalizedVersion::fromString($version),
        );

        self::assertTrue($one->equals($two));
    }
}
