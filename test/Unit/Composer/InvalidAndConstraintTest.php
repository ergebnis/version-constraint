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
 * @covers \Ergebnis\VersionConstraint\Composer\InvalidAndConstraint
 */
final class InvalidAndConstraintTest extends Framework\TestCase
{
    use Test\Util\Helper;

    public function testNotRecognizedByComposerReturnsInvalidAndConstraint(): void
    {
        $value = self::faker()->word();

        $exception = Composer\InvalidAndConstraint::notRecognizedByComposer($value);

        $message = \sprintf(
            'Value "%s" is not an and-constraint that Composer recognizes.',
            $value,
        );

        self::assertSame($message, $exception->getMessage());
    }

    public function testWithoutSingleVersionConstraintsReturnsInvalidAndConstraint(): void
    {
        $exception = Composer\InvalidAndConstraint::withoutSingleVersionConstraints();

        self::assertSame('An and-constraint requires at least one single version constraint.', $exception->getMessage());
    }

    public function testChangesStructureWhenPrintedReturnsInvalidAndConstraint(): void
    {
        $value = self::faker()->word();

        $exception = Composer\InvalidAndConstraint::changesStructureWhenPrinted($value);

        $message = \sprintf(
            'Value "%s" does not parse into the same constraints it was printed from.',
            $value,
        );

        self::assertSame($message, $exception->getMessage());
    }
}
