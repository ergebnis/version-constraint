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

final class InvalidAndConstraint extends \InvalidArgumentException
{
    public static function notRecognizedByComposer(string $value): self
    {
        return new self(\sprintf(
            'Value "%s" is not an and-constraint that Composer recognizes.',
            $value,
        ));
    }

    public static function withoutSingleVersionConstraints(): self
    {
        return new self('An and-constraint requires at least one single version constraint.');
    }

    public static function changesStructureWhenPrinted(string $value): self
    {
        return new self(\sprintf(
            'Value "%s" does not parse into the same constraints it was printed from.',
            $value,
        ));
    }
}
