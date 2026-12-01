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

final class OrConstraint
{
    /**
     * @var list<AndConstraint>
     */
    private array $andConstraints;

    /**
     * @var list<string>
     */
    private array $separators;

    /**
     * @param list<AndConstraint> $andConstraints
     * @param list<string>        $separators
     */
    private function __construct(
        array $andConstraints,
        array $separators
    ) {
        $this->andConstraints = $andConstraints;
        $this->separators = $separators;
    }

    /**
     * @see https://github.com/composer/semver/blob/3.6.0/src/VersionParser.php#L257
     *
     * @throws InvalidOrConstraint
     */
    public static function fromString(string $value): self
    {
        if (\trim($value) !== $value) {
            throw InvalidOrConstraint::notRecognizedByComposer($value);
        }

        $parts = \preg_split(
            '{(\s*\|\|?\s*)}',
            $value,
            -1,
            \PREG_SPLIT_DELIM_CAPTURE,
        );

        if (!\is_array($parts)) {
            throw InvalidOrConstraint::notRecognizedByComposer($value);
        }

        $andConstraints = [];
        $separators = [];

        foreach ($parts as $index => $part) {
            if (1 === $index % 2) {
                $separators[] = $part;

                continue;
            }

            try {
                $andConstraints[] = AndConstraint::fromString($part);
            } catch (InvalidAndConstraint $exception) {
                throw InvalidOrConstraint::notRecognizedByComposer($value);
            }
        }

        return new self(
            $andConstraints,
            $separators,
        );
    }

    public function toString(): string
    {
        $value = '';

        foreach ($this->andConstraints as $index => $andConstraint) {
            if (0 < $index) {
                $value .= $this->separators[$index - 1];
            }

            $value .= $andConstraint->toString();
        }

        return $value;
    }

    /**
     * @return list<AndConstraint>
     */
    public function andConstraints(): array
    {
        return $this->andConstraints;
    }

    /**
     * @return list<string>
     */
    public function separators(): array
    {
        return $this->separators;
    }
}
