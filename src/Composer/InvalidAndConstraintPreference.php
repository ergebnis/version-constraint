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

namespace Ergebnis\VersionConstraint\Composer;

final class InvalidAndConstraintPreference extends \InvalidArgumentException
{
    public static function returnedAndConstraintThatWasNotPassed(AndConstraintPreference $andConstraintPreference): self
    {
        return new self(\sprintf(
            'Preference "%s" returned an and-constraint that was not passed to it.',
            \get_class($andConstraintPreference),
        ));
    }
}
