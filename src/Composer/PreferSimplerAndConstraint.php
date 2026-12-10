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

final class PreferSimplerAndConstraint implements AndConstraintPreference
{
    public function preferred(
        AndConstraint $andConstraint,
        AndConstraint ...$andConstraints
    ): AndConstraint {
        $preferredAndConstraint = $andConstraint;

        foreach ($andConstraints as $candidate) {
            if (self::isSimpler($candidate, $preferredAndConstraint)) {
                $preferredAndConstraint = $candidate;
            }
        }

        return $preferredAndConstraint;
    }

    private static function isSimpler(
        AndConstraint $one,
        AndConstraint $two
    ): bool {
        $result = \count($one->singleVersionConstraints()) <=> \count($two->singleVersionConstraints());

        if (0 !== $result) {
            return -1 === $result;
        }

        return \strlen($one->toString()) < \strlen($two->toString());
    }
}
