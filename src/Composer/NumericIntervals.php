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

final class NumericIntervals
{
    /**
     * @var list<NumericInterval>
     */
    private array $values;

    /**
     * @param list<NumericInterval> $values
     */
    private function __construct(array $values)
    {
        $this->values = $values;
    }

    public static function create(NumericInterval ...$values): self
    {
        return new self($values);
    }

    public static function any(): self
    {
        return self::create(NumericInterval::any());
    }

    public static function none(): self
    {
        return self::create();
    }

    /**
     * @return list<NumericInterval>
     */
    public function values(): array
    {
        return $this->values;
    }

    public function equals(self $other): bool
    {
        if (\count($this->values) !== \count($other->values)) {
            return false;
        }

        foreach ($this->values as $index => $value) {
            if (!$value->equals($other->values[$index])) {
                return false;
            }
        }

        return true;
    }
}
