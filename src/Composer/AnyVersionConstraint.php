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

final class AnyVersionConstraint implements SingleVersionConstraint
{
    private ?Intervals $intervals = null;
    private string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    /**
     * @throws InvalidAnyVersionConstraint
     */
    public static function fromString(string $value): self
    {
        if (1 !== \preg_match('{^(v)?[xX*](\.[xX*])*$}i', $value)) {
            throw InvalidAnyVersionConstraint::notRecognizedByComposer($value);
        }

        return new self($value);
    }

    /**
     * @internal
     */
    public static function implied(): self
    {
        return new self('');
    }

    public function toString(): string
    {
        return $this->value;
    }

    public function intervals(): Intervals
    {
        if (!$this->intervals instanceof Intervals) {
            $this->intervals = IntervalsFactory::fromSingleVersionConstraint($this);
        }

        return $this->intervals;
    }

    public function withAsterisks(): self
    {
        return new self(\str_replace(
            [
                'x',
                'X',
            ],
            '*',
            $this->value,
        ));
    }
}
