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

        $leadingWhitespace = \substr(
            $value,
            0,
            \strlen($value) - \strlen(\ltrim($value)),
        );

        $trailingWhitespace = \substr(
            $value,
            \strlen(\rtrim($value)),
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

    public function intervals(): Intervals
    {
        return $this->orConstraint->intervals();
    }

    public function withoutSurroundingWhitespace(): self
    {
        return new self(
            '',
            $this->orConstraint,
            '',
        );
    }

    public function withOrConstraint(OrConstraint $orConstraint): self
    {
        return new self(
            $this->leadingWhitespace,
            $orConstraint,
            $this->trailingWhitespace,
        );
    }
}
