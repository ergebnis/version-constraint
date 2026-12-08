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

final class StabilityFlagVersionConstraint implements SingleVersionConstraint
{
    private ?Intervals $intervals = null;
    private string $value;
    private SingleVersionConstraint $constraint;
    private StabilityFlag $stabilityFlag;

    private function __construct(
        string $value,
        SingleVersionConstraint $constraint,
        StabilityFlag $stabilityFlag
    ) {
        $this->value = $value;
        $this->constraint = $constraint;
        $this->stabilityFlag = $stabilityFlag;
    }

    /**
     * @throws InvalidStabilityFlagVersionConstraint
     */
    public static function fromString(string $value): self
    {
        if (1 !== \preg_match(Pattern::STABILITY_FLAG, $value, $matches)) {
            throw InvalidStabilityFlagVersionConstraint::notRecognizedByComposer($value);
        }

        if ('' === $matches['constraint']) {
            return new self(
                $value,
                AnyVersionConstraint::implied(),
                StabilityFlag::fromString($matches['stabilityFlag']),
            );
        }

        try {
            $constraint = SingleVersionConstraintParser::parseWithoutStabilityFlag($matches['constraint']);
        } catch (InvalidSingleVersionConstraint $invalidSingleVersionConstraint) {
            throw InvalidStabilityFlagVersionConstraint::notRecognizedByComposer($value);
        }

        return new self(
            $value,
            $constraint,
            StabilityFlag::fromString($matches['stabilityFlag']),
        );
    }

    public function toString(): string
    {
        return $this->value;
    }

    public function constraint(): SingleVersionConstraint
    {
        return $this->constraint;
    }

    public function stabilityFlag(): StabilityFlag
    {
        return $this->stabilityFlag;
    }

    /**
     * @throws InvalidStabilityFlagVersionConstraint
     */
    public function withConstraint(SingleVersionConstraint $constraint): self
    {
        $value = \sprintf(
            '%s@%s',
            $constraint->toString(),
            $this->stabilityFlag->toString(),
        );

        if (1 === \preg_match('{[,\s@]}', $constraint->toString())) {
            throw InvalidStabilityFlagVersionConstraint::notRecognizedByComposer($value);
        }

        return new self(
            $value,
            $constraint,
            $this->stabilityFlag,
        );
    }

    public function withStabilityFlag(StabilityFlag $stabilityFlag): self
    {
        return new self(
            \sprintf(
                '%s@%s',
                $this->constraint->toString(),
                $stabilityFlag->toString(),
            ),
            $this->constraint,
            $stabilityFlag,
        );
    }

    public function intervals(): Intervals
    {
        if (!$this->intervals instanceof Intervals) {
            $this->intervals = IntervalsFactory::fromSingleVersionConstraint($this);
        }

        return $this->intervals;
    }
}
