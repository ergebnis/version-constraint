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
 * @covers \Ergebnis\VersionConstraint\Composer\InvalidOrConstraint
 */
final class InvalidOrConstraintTest extends Framework\TestCase
{
    use Test\Util\Helper;

    public function testNotRecognizedByComposerReturnsInvalidOrConstraint(): void
    {
        $value = self::faker()->word();

        $exception = Composer\InvalidOrConstraint::notRecognizedByComposer($value);

        $message = \sprintf(
            'Value "%s" is not an or-constraint that Composer recognizes.',
            $value,
        );

        self::assertSame($message, $exception->getMessage());
    }

    public function testWithoutAndConstraintsReturnsInvalidOrConstraint(): void
    {
        $exception = Composer\InvalidOrConstraint::withoutAndConstraints();

        self::assertSame('An or-constraint requires at least one and-constraint.', $exception->getMessage());
    }

    public function testChangesStructureWhenPrintedReturnsInvalidOrConstraint(): void
    {
        $value = self::faker()->word();

        $exception = Composer\InvalidOrConstraint::changesStructureWhenPrinted($value);

        $message = \sprintf(
            'Value "%s" does not parse into the same constraints it was printed from.',
            $value,
        );

        self::assertSame($message, $exception->getMessage());
    }
}
