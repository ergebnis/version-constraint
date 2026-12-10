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

final class SortDirection
{
    private string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function ascending(): self
    {
        return new self('ascending');
    }

    public static function descending(): self
    {
        return new self('descending');
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }
}
