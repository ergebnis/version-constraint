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

final class VersionConstraint
{
    private string $leadingWhitespace;
    private OrConstraint $orConstraint;
    private string $trailingWhitespace;

    private function __construct(
        string $leadingWhitespace,
        OrConstraint $orConstraint,
        string $trailingWhitespace
    ) {
        $this->leadingWhitespace = $leadingWhitespace;
        $this->orConstraint = $orConstraint;
        $this->trailingWhitespace = $trailingWhitespace;
    }

    /**
     * @throws InvalidVersionConstraint
     */
    public static function fromString(string $value): self
    {
        $trimmed = \trim($value);

        if ('' === $trimmed) {
            throw InvalidVersionConstraint::notRecognizedByComposer($value);
        }

        $leadingWhitespace = \mb_substr(
            $value,
            0,
            \mb_strlen($value) - \mb_strlen(\ltrim($value)),
        );

        $trailingWhitespace = \mb_substr(
            $value,
            \mb_strlen(\rtrim($value)),
        );

        try {
            $orConstraint = OrConstraint::fromString($trimmed);
        } catch (InvalidOrConstraint $invalidOrConstraint) {
            throw InvalidVersionConstraint::notRecognizedByComposer($value);
        }

        return new self(
            $leadingWhitespace,
            $orConstraint,
            $trailingWhitespace,
        );
    }

    public function toString(): string
    {
        return $this->leadingWhitespace . $this->orConstraint->toString() . $this->trailingWhitespace;
    }

    public function leadingWhitespace(): string
    {
        return $this->leadingWhitespace;
    }

    public function orConstraint(): OrConstraint
    {
        return $this->orConstraint;
    }

    public function trailingWhitespace(): string
    {
        return $this->trailingWhitespace;
    }
}
