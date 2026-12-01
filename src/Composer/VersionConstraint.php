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

final class VersionConstraint implements Constraint
{
    private Whitespace $leadingWhitespace;
    private OrConstraint $orConstraint;
    private Whitespace $trailingWhitespace;

    private function __construct(
        Whitespace $leadingWhitespace,
        OrConstraint $orConstraint,
        Whitespace $trailingWhitespace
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

        $leadingWhitespace = Whitespace::fromString(\substr(
            $value,
            0,
            \strlen($value) - \strlen(\ltrim($value)),
        ));

        $trailingWhitespace = Whitespace::fromString(\substr(
            $value,
            \strlen(\rtrim($value)),
        ));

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
        return \sprintf(
            '%s%s%s',
            $this->leadingWhitespace->toString(),
            $this->orConstraint->toString(),
            $this->trailingWhitespace->toString(),
        );
    }

    public function leadingWhitespace(): Whitespace
    {
        return $this->leadingWhitespace;
    }

    public function orConstraint(): OrConstraint
    {
        return $this->orConstraint;
    }

    public function trailingWhitespace(): Whitespace
    {
        return $this->trailingWhitespace;
    }

    public function intervals(): Intervals
    {
        return $this->orConstraint->intervals();
    }
}
