<?php

declare(strict_types=1);

/**
 * Copyright (c) 2017-2026 Andreas Möller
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
 * @covers \Ergebnis\VersionConstraint\Composer\InvalidNormalizedVersion
 */
final class InvalidNormalizedVersionTest extends Framework\TestCase
{
    use Test\Util\Helper;

    public function testEmptyOrContainsWhitespaceReturnsInvalidNormalizedVersion(): void
    {
        $value = self::faker()->word();

        $exception = Composer\InvalidNormalizedVersion::emptyOrContainsWhitespace($value);

        $message = \sprintf(
            'Value "%s" is empty or contains whitespace, which a normalized version cannot.',
            $value,
        );

        self::assertSame($message, $exception->getMessage());
    }
}
