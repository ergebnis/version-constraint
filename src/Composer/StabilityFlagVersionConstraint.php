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
    private string $value;
    private SingleVersionConstraint $constraint;
    private string $stabilityFlag;

    private function __construct(
        string $value,
        SingleVersionConstraint $constraint,
        string $stabilityFlag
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
                $matches['stabilityFlag'],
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
            $matches['stabilityFlag'],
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

    public function stabilityFlag(): string
    {
        return $this->stabilityFlag;
    }

    public function intervals(): Intervals
    {
        return IntervalsFactory::fromSingleVersionConstraint($this);
    }
}
