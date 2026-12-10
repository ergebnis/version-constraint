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
 * @covers \Ergebnis\VersionConstraint\Composer\InvalidAndConstraintPreference
 */
final class InvalidAndConstraintPreferenceTest extends Framework\TestCase
{
    public function testReturnedAndConstraintThatWasNotPassedReturnsInvalidAndConstraintPreference(): void
    {
        $andConstraintPreference = new Composer\DefaultAndConstraintPreference();

        $exception = Composer\InvalidAndConstraintPreference::returnedAndConstraintThatWasNotPassed($andConstraintPreference);

        $message = \sprintf(
            'Preference "%s" returned an and-constraint that was not passed to it.',
            Composer\DefaultAndConstraintPreference::class,
        );

        self::assertSame($message, $exception->getMessage());
    }
}
