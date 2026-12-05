<?php

declare(strict_types=1);

/**
 * Copyright (c) 2017-2026 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/version-constraint
 */

namespace Ergebnis\VersionConstraint\Composer;

final class NormalizedVersion
{
    private const NOT_EMPTY_WITHOUT_WHITESPACE = '{^\S+$}D';
    private string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    /**
     * @throws InvalidNormalizedVersion
     */
    public static function fromString(string $value): self
    {
        if (1 !== \preg_match(self::NOT_EMPTY_WITHOUT_WHITESPACE, $value)) {
            throw InvalidNormalizedVersion::emptyOrContainsWhitespace($value);
        }

        return new self($value);
    }

    public function toString(): string
    {
        return $this->value;
    }

    /**
     * @see https://www.php.net/manual/en/function.version-compare.php
     */
    public function compare(self $other): int
    {
        return \version_compare(
            $this->value,
            $other->value,
        );
    }
}
