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
     * @var list<Branch>
     */
    private array $values;
    private bool $isExclusive;

    /**
     * @param list<Branch> $values
     */
    private function __construct(
        array $values,
        bool $isExclusive
    ) {
        $this->values = $values;
        $this->isExclusive = $isExclusive;
    }

    public static function including(Branch ...$values): self
    {
        return new self(
            self::unique(...$values),
            false,
        );
    }

    public static function excluding(Branch ...$values): self
    {
        return new self(
            self::unique(...$values),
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
     * @return list<Branch>
     */
    public function values(): array
    {
        return $this->values;
    }

    public function isExclusive(): bool
    {
        return $this->isExclusive;
    }

    public function equals(self $other): bool
    {
        if ($this->isExclusive !== $other->isExclusive) {
            return false;
        }

        if (\count($this->values) !== \count($other->values)) {
            return false;
        }

        $otherValues = [];

        foreach ($other->values as $otherValue) {
            $otherValues[$otherValue->toString()] = $otherValue;
        }

        foreach ($this->values as $value) {
            if (!\array_key_exists($value->toString(), $otherValues)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @return list<Branch>
     */
    private static function unique(Branch ...$values): array
    {
        $unique = [];

        foreach ($values as $value) {
            $unique[$value->toString()] = $value;
        }

        return \array_values($unique);
    }
}
