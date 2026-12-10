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

final class VersionConstraintComparator
{
    public function compare(
        VersionConstraint $a,
        VersionConstraint $b
    ): int {
        $result = $a->intervals()->compare($b->intervals());

        if (0 !== $result) {
            return $result;
        }

        $result = \strcmp(
            $a->toString(),
            $b->toString(),
        );

        return $result <=> 0;
    }
}
