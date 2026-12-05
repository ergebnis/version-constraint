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

final class InvalidSeparatorCount extends \InvalidArgumentException
{
    public static function notOneLessThanOperands(
        int $separators,
        int $operands
    ): self {
        return new self(\sprintf(
            'Expected %d separators for %d operands, got %d.',
            $operands - 1,
            $operands,
            $separators,
        ));
    }
}
