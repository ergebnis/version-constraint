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

final class Bound
{
    private string $operator;
    private NormalizedVersion $version;

    private function __construct(
        string $operator,
        NormalizedVersion $version
    ) {
        $this->operator = $operator;
        $this->version = $version;
    }

    public static function create(
        string $operator,
        NormalizedVersion $version
    ): self {
        return new self(
            $operator,
            $version,
        );
    }

    public static function zero(): self
    {
        return new self(
            '>=',
            NormalizedVersion::fromString('0.0.0.0-dev'),
        );
    }

    public static function positiveInfinity(): self
    {
        return new self(
            '<',
            NormalizedVersion::fromString(\PHP_INT_MAX . '.0.0.0'),
        );
    }

    public function operator(): string
    {
        return $this->operator;
    }

    public function version(): NormalizedVersion
    {
        return $this->version;
    }
}
