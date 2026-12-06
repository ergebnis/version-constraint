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
}
