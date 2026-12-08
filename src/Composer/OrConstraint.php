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

final class OrConstraint implements VersionConstraint
{
    private ?Intervals $intervals = null;

    /**
     * @var list<AndConstraint>
     */
    private array $andConstraints;

    /**
     * @var list<OrSeparator>
     */
    private array $separators;

    /**
     * @param list<AndConstraint> $andConstraints
     * @param list<OrSeparator>   $separators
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
        \preg_match_all(
            Pattern::OR_SEPARATOR,
            $value,
            $matches,
            \PREG_OFFSET_CAPTURE,
        );

        $parts = [];
        $offset = 0;

        foreach ($matches[0] as [$separator, $position]) {
            $parts[] = \substr(
                $value,
                $offset,
                $position - $offset,
            );
            $parts[] = $separator;
            $offset = $position + \strlen($separator);
        }

        $parts[] = \substr(
            $value,
            $offset,
        );

        $andConstraints = [];
        $separators = [];

        foreach ($parts as $index => $part) {
            if (1 === $index % 2) {
                $separators[] = OrSeparator::fromString($part);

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
                $value .= $this->separators[$index - 1]->toString();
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
     * @return list<OrSeparator>
     */
    public function separators(): array
    {
        return $this->separators;
    }

    public function intervals(): Intervals
    {
        if (!$this->intervals instanceof Intervals) {
            $this->intervals = IntervalsFactory::fromOrConstraint($this);
        }

        return $this->intervals;
    }
}
