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

final class RegularExpressionVersionConstraintParser implements VersionConstraintParser
{
    public function parse(string $value): VersionConstraint
    {
        try {
            $orConstraint = OrConstraint::fromString(\trim($value));
        } catch (InvalidOrConstraint $invalidOrConstraint) {
            throw InvalidVersionConstraint::notRecognizedByComposer($value);
        }

        return $orConstraint->mostSpecificVersionConstraint();
    }
}
