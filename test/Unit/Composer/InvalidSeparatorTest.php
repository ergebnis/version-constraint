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
 * @covers \Ergebnis\VersionConstraint\Composer\InvalidSeparator
 */
final class InvalidSeparatorTest extends Framework\TestCase
{
    use Test\Util\Helper;

    public function testNotAnOrSeparatorReturnsInvalidSeparator(): void
    {
        $value = self::faker()->word();

        $exception = Composer\InvalidSeparator::notAnOrSeparator($value);

        $message = \sprintf(
            'Value "%s" is not a separator between or-constraints.',
            $value,
        );

        self::assertSame($message, $exception->getMessage());
    }

    public function testNotAnAndSeparatorReturnsInvalidSeparator(): void
    {
        $value = self::faker()->word();

        $exception = Composer\InvalidSeparator::notAnAndSeparator($value);

        $message = \sprintf(
            'Value "%s" is not a separator between single version constraints.',
            $value,
        );

        self::assertSame($message, $exception->getMessage());
    }
}
