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

final class GreaterThanOrEqualVersionRange implements SingleVersionConstraintWithVersion
{
    private const OPERATORS = [
        '>=',
    ];
    private Comparison $comparison;

    private function __construct(Comparison $comparison)
    {
        $this->comparison = $comparison;
    }

    /**
     * @throws InvalidGreaterThanOrEqualVersionRange
     */
    public static function fromString(string $value): self
    {
        try {
            $comparison = Comparison::fromString($value);
        } catch (InvalidVersion $invalidVersion) {
            throw InvalidGreaterThanOrEqualVersionRange::notRecognizedByComposer($value);
        }

        if (!\in_array($comparison->operator(), self::OPERATORS, true)) {
            throw InvalidGreaterThanOrEqualVersionRange::notRecognizedByComposer($value);
        }

        return new self($comparison);
    }

    public function toString(): string
    {
        return $this->comparison->toString();
    }

    public function operator(): string
    {
        return $this->comparison->operator();
    }

    public function version(): Version
    {
        return $this->comparison->version();
    }

    public function intervals(): Intervals
    {
        return IntervalsFactory::fromSingleVersionConstraint($this);
    }

    /**
     * @throws InvalidGreaterThanOrEqualVersionRange
     */
    public function withVersion(Version $version): self
    {
        return self::fromString($this->comparison->withVersion($version));
    }
}
