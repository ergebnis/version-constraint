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

final class NumericVersionPrecision
{
    private int $value;

    private function __construct(int $value)
    {
        $this->value = $value;
    }

    public static function major(): self
    {
        return new self(1);
    }

    public static function minor(): self
    {
        return new self(2);
    }

    public static function patch(): self
    {
        return new self(3);
    }

    public function toInt(): int
    {
        return $this->value;
    }
}
