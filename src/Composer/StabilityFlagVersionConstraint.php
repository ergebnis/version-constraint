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
        if (1 !== \preg_match(self::STABILITY_FLAG_VERSION_CONSTRAINT, $value, $matches)) {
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
}
