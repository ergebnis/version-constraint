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

namespace Ergebnis\VersionConstraint\Test\Unit\Composer\Exception;

use Ergebnis\VersionConstraint\Composer;
use Ergebnis\VersionConstraint\Test;
use PHPUnit\Framework;

/**
 * @covers \Ergebnis\VersionConstraint\Composer\Exception\InvalidTildeVersionRange
 */
final class InvalidTildeVersionRangeTest extends Framework\TestCase
{
    use Test\Util\Helper;

    public function testNotRecognizedByComposerReturnsInvalidTildeVersionRange(): void
    {
        $value = self::faker()->word();

        $exception = Composer\Exception\InvalidTildeVersionRange::notRecognizedByComposer($value);

        $message = \sprintf(
            'Value "%s" is not a tilde version range that Composer recognizes.',
            $value,
        );

        self::assertSame($message, $exception->getMessage());
    }
}
