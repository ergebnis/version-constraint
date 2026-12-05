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
 * @covers \Ergebnis\VersionConstraint\Composer\InvalidSeparatorCount
 */
final class InvalidSeparatorCountTest extends Framework\TestCase
{
    use Test\Util\Helper;

    public function testNotOneLessThanOperandsReturnsInvalidSeparatorCount(): void
    {
        $faker = self::faker();

        $separators = $faker->numberBetween(0, 5);
        $operands = $faker->numberBetween(6, 10);

        $exception = Composer\InvalidSeparatorCount::notOneLessThanOperands(
            $separators,
            $operands,
        );

        $message = \sprintf(
            'Expected %d separators for %d operands, got %d.',
            $operands - 1,
            $operands,
            $separators,
        );

        self::assertSame($message, $exception->getMessage());
    }
}
