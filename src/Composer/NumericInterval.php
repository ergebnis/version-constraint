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

final class NumericInterval
{
    private Bound $start;
    private Bound $end;

    private function __construct(
        Bound $start,
        Bound $end
    ) {
        $this->start = $start;
        $this->end = $end;
    }

    public static function create(
        Bound $start,
        Bound $end
    ): self {
        return new self(
            $start,
            $end,
        );
    }

    public static function any(): self
    {
        return new self(
            Bound::zero(),
            Bound::positiveInfinity(),
        );
    }

    public function start(): Bound
    {
        return $this->start;
    }

    public function end(): Bound
    {
        return $this->end;
    }

    public function equals(self $other): bool
    {
        if (!$this->start->equals($other->start)) {
            return false;
        }

        if (!$this->end->equals($other->end)) {
            return false;
        }

        return true;
    }
}
