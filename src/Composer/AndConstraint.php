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

final class AndConstraint implements VersionConstraint
{
    private ?Intervals $intervals = null;

    /**
     * @var list<SingleVersionConstraint>
     */
    private array $singleVersionConstraints;

    /**
     * @var list<AndSeparator>
     */
    private array $separators;

    /**
     * @param list<SingleVersionConstraint> $singleVersionConstraints
     * @param list<AndSeparator>            $separators
     */
    private function __construct(
        array $singleVersionConstraints,
        array $separators
    ) {
        $this->singleVersionConstraints = $singleVersionConstraints;
        $this->separators = $separators;
    }

    /**
     * @see https://github.com/composer/semver/blob/3.6.0/src/VersionParser.php#L264
     *
     * @throws InvalidAndConstraint
     */
    public static function fromString(string $value): self
    {
        if (\trim($value) !== $value) {
            throw InvalidAndConstraint::notRecognizedByComposer($value);
        }

        \preg_match_all(
            Pattern::AND_SEPARATOR,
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

        $singleVersionConstraints = [];
        $separators = [];

        foreach ($parts as $index => $part) {
            if (1 === $index % 2) {
                $separators[] = AndSeparator::fromString($part);

                continue;
            }

            try {
                $singleVersionConstraints[] = SingleVersionConstraintParser::parse($part);
            } catch (InvalidSingleVersionConstraint $exception) {
                throw InvalidAndConstraint::notRecognizedByComposer($value);
            }
        }

        return new self(
            $singleVersionConstraints,
            $separators,
        );
    }

    public function toString(): string
    {
        $value = '';

        foreach ($this->singleVersionConstraints as $index => $singleVersionConstraint) {
            if (0 < $index) {
                $value .= $this->separators[$index - 1]->toString();
            }

            $value .= $singleVersionConstraint->toString();
        }

        return $value;
    }

    /**
     * @return list<SingleVersionConstraint>
     */
    public function singleVersionConstraints(): array
    {
        return $this->singleVersionConstraints;
    }

    /**
     * @return list<AndSeparator>
     */
    public function separators(): array
    {
        return $this->separators;
    }

    public function intervals(): Intervals
    {
        if (!$this->intervals instanceof Intervals) {
            $this->intervals = IntervalsFactory::fromAndConstraint($this);
        }

        return $this->intervals;
    }
}
