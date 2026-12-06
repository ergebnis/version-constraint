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
 * @covers \Ergebnis\VersionConstraint\Composer\InvalidLessThanVersionRange
 */
final class InvalidLessThanVersionRangeTest extends Framework\TestCase
{
    use Test\Util\Helper;

    public function testNotRecognizedByComposerReturnsInvalidLessThanVersionRange(): void
    {
        $value = self::faker()->word();

        $exception = Composer\InvalidLessThanVersionRange::notRecognizedByComposer($value);

        $message = \sprintf(
            'Value "%s" is not a less than version range that Composer recognizes.',
            $value,
        );

        self::assertSame($message, $exception->getMessage());
    }
}
