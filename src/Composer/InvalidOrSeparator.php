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

final class InvalidOrSeparator extends \InvalidArgumentException
{
    public static function notRecognizedByComposer(string $value): self
    {
        return new self(\sprintf(
            'Value "%s" is not a separator between and-constraints that Composer recognizes.',
            $value,
        ));
    }
}
