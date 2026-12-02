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

final class LessThanOrEqualVersionRange implements SingleVersionConstraintWithVersion
{
    private const OPERATORS = [
        '<=',
    ];
    private Comparison $comparison;

    private function __construct(Comparison $comparison)
    {
        $this->comparison = $comparison;
    }

    /**
     * @throws InvalidLessThanOrEqualVersionRange
     */
    public static function fromString(string $value): self
    {
        try {
            $comparison = Comparison::fromString($value);
        } catch (InvalidVersion $invalidVersion) {
            throw InvalidLessThanOrEqualVersionRange::notRecognizedByComposer($value);
        }

        if (!\in_array($comparison->operator(), self::OPERATORS, true)) {
            throw InvalidLessThanOrEqualVersionRange::notRecognizedByComposer($value);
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
     * @throws InvalidLessThanOrEqualVersionRange
     */
    public function withVersion(Version $version): self
    {
        return self::fromString($this->comparison->withVersion($version));
    }
}
