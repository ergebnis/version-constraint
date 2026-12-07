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

final class HyphenatedVersionRange implements SingleVersionConstraint
{
    private ?Intervals $intervals = null;
    private string $value;
    private Version $from;
    private HyphenatedVersionRangeSeparator $separator;
    private Version $to;

    private function __construct(
        string $value,
        Version $from,
        HyphenatedVersionRangeSeparator $separator,
        Version $to
    ) {
        $this->value = $value;
        $this->from = $from;
        $this->separator = $separator;
        $this->to = $to;
    }

    /**
     * @throws InvalidHyphenatedVersionRange
     */
    public static function fromString(string $value): self
    {
        if (1 !== \preg_match('{^(?P<from>' . Pattern::NUMERIC_VERSION . ')(?P<separator> +- +)(?P<to>' . Pattern::NUMERIC_VERSION . ')$}i', $value, $matches)) {
            throw InvalidHyphenatedVersionRange::notRecognizedByComposer($value);
        }

        try {
            $from = Version::fromString($matches['from']);
        } catch (InvalidVersion $invalidVersion) {
            throw InvalidHyphenatedVersionRange::notRecognizedByComposer($value);
        }

        try {
            $to = Version::fromString($matches['to']);
        } catch (InvalidVersion $invalidVersion) {
            throw InvalidHyphenatedVersionRange::notRecognizedByComposer($value);
        }

        return new self(
            $value,
            $from,
            HyphenatedVersionRangeSeparator::fromString($matches['separator']),
            $to,
        );
    }

    public function toString(): string
    {
        return $this->value;
    }

    public function from(): Version
    {
        return $this->from;
    }

    public function separator(): HyphenatedVersionRangeSeparator
    {
        return $this->separator;
    }

    public function to(): Version
    {
        return $this->to;
    }

    public function intervals(): Intervals
    {
        if (!$this->intervals instanceof Intervals) {
            $this->intervals = IntervalsFactory::fromSingleVersionConstraint($this);
        }

        return $this->intervals;
    }
}
