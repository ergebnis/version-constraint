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

final class InvalidNormalizedVersion extends \InvalidArgumentException
{
    public static function emptyOrContainsWhitespace(string $value): self
    {
        return new self(\sprintf(
            'Value "%s" is empty or contains whitespace, which a normalized version cannot.',
            $value,
        ));
    }
}
