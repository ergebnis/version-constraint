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
    private const STABILITY_FLAG_VERSION_CONSTRAINT = '{^(?P<constraint>' . Pattern::OPERAND . '*?)@(?P<stabilityFlag>' . Pattern::STABILITIES . ')$}i';
    private SingleVersionConstraint $constraint;
    private string $stabilityFlag;

    private function __construct(
        SingleVersionConstraint $constraint,
        string $stabilityFlag
    ) {
        $this->constraint = $constraint;
        $this->stabilityFlag = $stabilityFlag;
    }

    /**
     * @throws InvalidStabilityFlagVersionConstraint
     */
    public static function fromString(string $value): self
    {
        if (1 !== \preg_match(self::STABILITY_FLAG_VERSION_CONSTRAINT, $value, $matches)) {
            throw InvalidStabilityFlagVersionConstraint::notRecognizedByComposer($value);
        }

        if ('' === $matches['constraint']) {
            return new self(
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
            $constraint,
            $matches['stabilityFlag'],
        );
    }

    public function toString(): string
    {
        return $this->constraint->toString() . '@' . $this->stabilityFlag;
    }

    public function constraint(): SingleVersionConstraint
    {
        return $this->constraint;
    }

    public function stabilityFlag(): string
    {
        return $this->stabilityFlag;
    }
}
