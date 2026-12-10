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

final class DefaultAndConstraintPreference implements AndConstraintPreference
{
    public function preferred(
        AndConstraint $andConstraint,
        AndConstraint ...$andConstraints
    ): AndConstraint {
        $preferredAndConstraint = $andConstraint;

        foreach ($andConstraints as $candidate) {
            if (self::isPreferred($candidate, $preferredAndConstraint)) {
                $preferredAndConstraint = $candidate;
            }
        }

        return $preferredAndConstraint;
    }

    private static function isPreferred(
        AndConstraint $one,
        AndConstraint $two
    ): bool {
        $countOne = \count($one->singleVersionConstraints());
        $countTwo = \count($two->singleVersionConstraints());

        if ($countOne < $countTwo) {
            return true;
        }

        if ($countOne > $countTwo) {
            return false;
        }

        $lengthOne = \strlen($one->toString());
        $lengthTwo = \strlen($two->toString());

        if ($lengthOne < $lengthTwo) {
            return true;
        }

        if ($lengthOne > $lengthTwo) {
            return false;
        }

        return self::countCaretVersionRanges($one) > self::countCaretVersionRanges($two);
    }

    private static function countCaretVersionRanges(AndConstraint $andConstraint): int
    {
        $caretVersionRanges = \array_filter($andConstraint->singleVersionConstraints(), static function (SingleVersionConstraint $singleVersionConstraint): bool {
            return $singleVersionConstraint instanceof CaretVersionRange;
        });

        return \count($caretVersionRanges);
    }
}
