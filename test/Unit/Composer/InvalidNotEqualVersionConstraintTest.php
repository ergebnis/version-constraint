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
 * @covers \Ergebnis\VersionConstraint\Composer\InvalidNotEqualVersionConstraint
 */
final class InvalidNotEqualVersionConstraintTest extends Framework\TestCase
{
    use Test\Util\Helper;

    public function testNotRecognizedByComposerReturnsInvalidNotEqualVersionConstraint(): void
    {
        $value = self::faker()->word();

        $exception = Composer\InvalidNotEqualVersionConstraint::notRecognizedByComposer($value);

        $message = \sprintf(
            'Value "%s" is not a not equal version constraint that Composer recognizes.',
            $value,
        );

        self::assertSame($message, $exception->getMessage());
    }
}
