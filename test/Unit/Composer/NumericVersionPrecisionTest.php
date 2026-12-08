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
 * @covers \Ergebnis\VersionConstraint\Composer\NumericVersionPrecision
 */
final class NumericVersionPrecisionTest extends Framework\TestCase
{
    public function testMajorReturnsNumericVersionPrecision(): void
    {
        $numericVersionPrecision = Composer\NumericVersionPrecision::major();

        self::assertSame(1, $numericVersionPrecision->toInt());
    }

    public function testMinorReturnsNumericVersionPrecision(): void
    {
        $numericVersionPrecision = Composer\NumericVersionPrecision::minor();

        self::assertSame(2, $numericVersionPrecision->toInt());
    }

    public function testPatchReturnsNumericVersionPrecision(): void
    {
        $numericVersionPrecision = Composer\NumericVersionPrecision::patch();

        self::assertSame(3, $numericVersionPrecision->toInt());
    }
}
