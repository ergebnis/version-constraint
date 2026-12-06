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

final class InvalidHyphenatedVersionRangeSeparator extends \InvalidArgumentException
{
    public static function notRecognizedByComposer(string $value): self
    {
        return new self(\sprintf(
            'Value "%s" is not a separator in a hyphenated version range that Composer recognizes.',
            $value,
        ));
    }
}
