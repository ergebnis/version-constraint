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

    /**
     * @see https://github.com/composer/semver/blob/3.6.0/src/Intervals.php#L53-L100
     */
    public function isSubsetOf(self $other): bool
    {
        $intersection = IntervalsFactory::intersection(
            $this,
            $other,
        );

        if (\count($intersection->numeric) !== \count($this->numeric)) {
            return false;
        }

        foreach ($intersection->numeric as $index => $interval) {
            $candidate = $this->numeric[$index];

            if (!self::boundsAreEqual($candidate->start(), $interval->start())) {
                return false;
            }

            if (!self::boundsAreEqual($candidate->end(), $interval->end())) {
                return false;
            }
        }

        if ($intersection->branches->isExclusive() !== $this->branches->isExclusive()) {
            return false;
        }

        if ($intersection->branches->names() !== $this->branches->names()) {
            return false;
        }

        return true;
    }

    public function equals(self $other): bool
    {
        if (\count($this->numeric) !== \count($other->numeric)) {
            return false;
        }

        foreach ($this->numeric as $index => $interval) {
            $otherInterval = $other->numeric[$index];

            if (!self::boundsAreEqual($interval->start(), $otherInterval->start())) {
                return false;
            }

            if (!self::boundsAreEqual($interval->end(), $otherInterval->end())) {
                return false;
            }
        }

        if ($this->branches->isExclusive() !== $other->branches->isExclusive()) {
            return false;
        }

        $names = $this->branches->names();
        $otherNames = $other->branches->names();

        \sort($names);
        \sort($otherNames);

        if ($names !== $otherNames) {
            return false;
        }

        return true;
    }

    private static function boundsAreEqual(
        Bound $one,
        Bound $two
    ): bool {
        if ($one->operator() !== $two->operator()) {
            return false;
        }

        if ($one->version()->toString() !== $two->version()->toString()) {
            return false;
        }

        return true;
    }
}
