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
    /**
     * @var list<Interval>
     */
    private array $numeric;
    private Branches $branches;

    /**
     * @param list<Interval> $numeric
     */
    private function __construct(
        array $numeric,
        Branches $branches
    ) {
        $this->numeric = $numeric;
        $this->branches = $branches;
    }

    /**
     * @param list<Interval> $numeric
     */
    public static function create(
        array $numeric,
        Branches $branches
    ): self {
        return new self(
            $numeric,
            $branches,
        );
    }

    /**
     * @return list<Interval>
     */
    public function numeric(): array
    {
        return $this->numeric;
    }

    public function branches(): Branches
    {
        return $this->branches;
    }
}
