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

final class Intervals
{
    private const END_OPERATOR_ORDER = [
        '<' => 0,
        '<=' => 1,
    ];
    private const START_OPERATOR_ORDER = [
        '>' => 1,
        '>=' => 0,
    ];
    private NumericIntervals $numericIntervals;
    private Branches $branches;

    private function __construct(
        NumericIntervals $numericIntervals,
        Branches $branches
    ) {
        $this->numericIntervals = $numericIntervals;
        $this->branches = $branches;
    }

    public static function create(
        NumericIntervals $numericIntervals,
        Branches $branches
    ): self {
        return new self(
            $numericIntervals,
            $branches,
        );
    }

    public function numericIntervals(): NumericIntervals
    {
        return $this->numericIntervals;
    }

    public function branches(): Branches
    {
        return $this->branches;
    }

    /**
     * @see https://github.com/composer/semver/blob/3.6.0/src/Intervals.php#L53-L100
     */
    public function isSubsetOf(self $other): bool
    {
        $intersection = IntervalsFactory::intersection(
            $this,
            $other,
        );

        return $intersection->equals($this);
    }

    public function equals(self $other): bool
    {
        if (!$this->numericIntervals->equals($other->numericIntervals)) {
            return false;
        }

        if (!$this->branches->equals($other->branches)) {
            return false;
        }

        return true;
    }

    public function compare(self $other): int
    {
        $result = self::compareNumericIntervals(
            $this->numericIntervals,
            $other->numericIntervals,
        );

        if (0 !== $result) {
            return $result;
        }

        return self::compareBranches(
            $this->branches,
            $other->branches,
        );
    }

    private static function compareNumericIntervals(
        NumericIntervals $a,
        NumericIntervals $b
    ): int {
        $valuesOfA = $a->values();
        $valuesOfB = $b->values();

        if (
            [] === $valuesOfA
            && [] !== $valuesOfB
        ) {
            return 1;
        }

        if (
            [] !== $valuesOfA
            && [] === $valuesOfB
        ) {
            return -1;
        }

        $count = \min(
            \count($valuesOfA),
            \count($valuesOfB),
        );

        for ($index = 0; $count > $index; ++$index) {
            $result = self::compareBounds(
                $valuesOfA[$index]->start(),
                $valuesOfB[$index]->start(),
                self::START_OPERATOR_ORDER,
            );

            if (0 !== $result) {
                return $result;
            }

            $result = self::compareBounds(
                $valuesOfA[$index]->end(),
                $valuesOfB[$index]->end(),
                self::END_OPERATOR_ORDER,
            );

            if (0 !== $result) {
                return $result;
            }
        }

        return \count($valuesOfA) <=> \count($valuesOfB);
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

    private static function compareBranches(
        Branches $a,
        Branches $b
    ): int {
        $result = $a->isExclusive() <=> $b->isExclusive();

        if (0 !== $result) {
            return $result;
        }

        $namesOfA = self::sortedNames($a);
        $namesOfB = self::sortedNames($b);

        $count = \min(
            \count($namesOfA),
            \count($namesOfB),
        );

        for ($index = 0; $count > $index; ++$index) {
            $result = \strnatcmp(
                $namesOfA[$index],
                $namesOfB[$index],
            );

            if (0 !== $result) {
                return $result <=> 0;
            }
        }

        return \count($namesOfA) <=> \count($namesOfB);
    }

    /**
     * @return list<string>
     */
    private static function sortedNames(Branches $branches): array
    {
        $names = \array_map(static function (Branch $branch): string {
            return $branch->toString();
        }, $branches->values());

        \sort($names, \SORT_NATURAL);

        return $names;
    }
}
