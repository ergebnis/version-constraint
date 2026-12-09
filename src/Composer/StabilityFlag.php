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

final class StabilityFlag
{
    private string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    /**
     * @throws InvalidStabilityFlag
     */
    public static function fromString(string $value): self
    {
        if (1 !== \preg_match('{^(?:' . Pattern::STABILITIES . ')$}i', $value)) {
            throw InvalidStabilityFlag::notRecognizedByComposer($value);
        }

        return new self($value);
    }

    public function toString(): string
    {
        return $this->value;
    }

    public function toStability(): Stability
    {
        return Stability::fromString($this->value);
    }
}
