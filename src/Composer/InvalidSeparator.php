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

final class InvalidSeparator extends \InvalidArgumentException
{
    public static function notAnOrSeparator(string $value): self
    {
        return new self(\sprintf(
            'Value "%s" is not a separator between or-constraints.',
            $value,
        ));
    }

    public static function notAnAndSeparator(string $value): self
    {
        return new self(\sprintf(
            'Value "%s" is not a separator between single version constraints.',
            $value,
        ));
    }
}
