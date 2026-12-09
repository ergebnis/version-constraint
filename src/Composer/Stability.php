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

final class Stability
{
    private const STABILITY_ORDER = [
        'RC' => 5,
        'alpha' => 15,
        'beta' => 10,
        'dev' => 20,
        'stable' => 0,
    ];
    private string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    /**
     * @throws InvalidStability
     */
    public static function fromString(string $value): self
    {
        foreach (\array_keys(self::STABILITY_ORDER) as $stability) {
            if (0 === \strcasecmp($stability, $value)) {
                return new self($stability);
            }
        }

        throw InvalidStability::notRecognizedByComposer($value);
    }

    public static function stable(): self
    {
        return new self('stable');
    }

    public static function rc(): self
    {
        return new self('RC');
    }

    public static function beta(): self
    {
        return new self('beta');
    }

    public static function alpha(): self
    {
        return new self('alpha');
    }

    public static function dev(): self
    {
        return new self('dev');
    }

    public function toString(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function compare(self $other): int
    {
        return self::STABILITY_ORDER[$this->value] <=> self::STABILITY_ORDER[$other->value];
    }
}
