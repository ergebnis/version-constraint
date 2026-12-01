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

        if (\count($intersection->numericIntervals->values()) !== \count($this->numericIntervals->values())) {
            return false;
        }

        foreach ($intersection->numericIntervals->values() as $index => $interval) {
            $candidate = $this->numericIntervals->values()[$index];

            if (!$candidate->start()->equals($interval->start())) {
                return false;
            }

            if (!$candidate->end()->equals($interval->end())) {
                return false;
            }
        }

        if (!$intersection->branches->equals($this->branches)) {
            return false;
        }

        return true;
    }
}
