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
        VersionConstraint $a,
        VersionConstraint $b
    ): int {
        $result = self::compareIntervals(
            $a->intervals(),
            $b->intervals(),
        );

        if (0 !== $result) {
            return $result;
        }

        $result = \strcmp(
            $a->toString(),
            $b->toString(),
        );

        return $result <=> 0;
    }

    private static function compareIntervals(
        Intervals $a,
        Intervals $b
    ): int {
        $numericIntervalsOfA = $a->numericIntervals()->values();
        $numericIntervalsOfB = $b->numericIntervals()->values();

        if (
            [] === $numericIntervalsOfA
            && [] !== $numericIntervalsOfB
        ) {
            return 1;
        }

        if (
            [] !== $numericIntervalsOfA
            && [] === $numericIntervalsOfB
        ) {
            return -1;
        }

        $count = \min(
            \count($numericIntervalsOfA),
            \count($numericIntervalsOfB),
        );

        for ($index = 0; $count > $index; ++$index) {
            $result = self::compareBounds(
                $numericIntervalsOfA[$index]->start(),
                $numericIntervalsOfB[$index]->start(),
                self::START_OPERATOR_ORDER,
            );

            if (0 !== $result) {
                return $result;
            }

            $result = self::compareBounds(
                $numericIntervalsOfA[$index]->end(),
                $numericIntervalsOfB[$index]->end(),
                self::END_OPERATOR_ORDER,
            );

            if (0 !== $result) {
                return $result;
            }
        }

        return \count($numericIntervalsOfA) <=> \count($numericIntervalsOfB);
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

        return $operatorOrder[$a->operator()->toString()] <=> $operatorOrder[$b->operator()->toString()];
    }
}
