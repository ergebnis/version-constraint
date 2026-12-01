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

final class Branches
{
    /**
     * @var list<string>
     */
    private array $names;
    private bool $isExclusive;

    /**
     * @param list<string> $names
     */
    private function __construct(
        array $names,
        bool $isExclusive
    ) {
        $this->names = $names;
        $this->isExclusive = $isExclusive;
    }

    public static function including(string ...$names): self
    {
        return new self(
            \array_values(\array_unique($names)),
            false,
        );
    }

    public static function excluding(string ...$names): self
    {
        return new self(
            \array_values(\array_unique($names)),
            true,
        );
    }

    public static function any(): self
    {
        return self::excluding();
    }

    public static function none(): self
    {
        return self::including();
    }

    /**
     * @return list<string>
     */
    public function names(): array
    {
        return $this->names;
    }

    public function isExclusive(): bool
    {
        return $this->isExclusive;
    }
}
