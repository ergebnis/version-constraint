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
    private const END_OPERATOR_ORDER = [
        '<' => 0,
        '<=' => 1,
    ];
    private const START_OPERATOR_ORDER = [
        '>' => 1,
        '>=' => 0,
    ];

    public function compare(
        Constraint $a,
        Constraint $b
    ): int {
        $result = self::compareIntervals(
            $a->intervals(),
            $b->intervals(),
        );

        if (0 !== $result) {
            return $result;
        }

        return \strcmp(
            $a->toString(),
            $b->toString(),
        ) <=> 0;
    }

    private static function compareIntervals(
        Intervals $a,
        Intervals $b
    ): int {
        $numericOfA = $a->numeric();
        $numericOfB = $b->numeric();

        if (
            [] === $numericOfA
            && [] !== $numericOfB
        ) {
            return 1;
        }

        if (
            [] !== $numericOfA
            && [] === $numericOfB
        ) {
            return -1;
        }

        $count = \min(
            \count($numericOfA),
            \count($numericOfB),
        );

        for ($index = 0; $count > $index; ++$index) {
            $result = self::compareBounds(
                $numericOfA[$index]->start(),
                $numericOfB[$index]->start(),
                self::START_OPERATOR_ORDER,
            );

            if (0 !== $result) {
                return $result;
            }

            $result = self::compareBounds(
                $numericOfA[$index]->end(),
                $numericOfB[$index]->end(),
                self::END_OPERATOR_ORDER,
            );

            if (0 !== $result) {
                return $result;
            }
        }

        return \count($numericOfA) <=> \count($numericOfB);
    }

    /**
     * @param array<string, int> $operatorOrder
     */
    private static function compareBounds(
        Bound $a,
        Bound $b,
        array $operatorOrder
    ): int {
        $result = $a->version()->compare($b->version());

        if (0 !== $result) {
            return $result;
        }

        return $operatorOrder[$a->operator()] <=> $operatorOrder[$b->operator()];
    }
}
