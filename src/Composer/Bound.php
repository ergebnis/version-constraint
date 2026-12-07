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
    private BoundOperator $operator;
    private NormalizedVersion $version;

    private function __construct(
        BoundOperator $operator,
        NormalizedVersion $version
    ) {
        $this->operator = $operator;
        $this->version = $version;
    }

    public static function create(
        BoundOperator $operator,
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
            BoundOperator::fromString('>='),
            NormalizedVersion::fromString('0.0.0.0-dev'),
        );
    }

    public static function positiveInfinity(): self
    {
        return new self(
            BoundOperator::fromString('<'),
            NormalizedVersion::fromString(\sprintf(
                '%d.0.0.0',
                \PHP_INT_MAX,
            )),
        );
    }

    public function operator(): BoundOperator
    {
        return $this->operator;
    }

    public function version(): NormalizedVersion
    {
        return $this->version;
    }

    public function equals(self $other): bool
    {
        if (!$this->operator->equals($other->operator)) {
            return false;
        }

        if (!$this->version->equals($other->version)) {
            return false;
        }

        return true;
    }
}
