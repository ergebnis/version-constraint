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
    private NumericVersion $from;
    private HyphenatedVersionRangeSeparator $separator;
    private NumericVersion $to;

    private function __construct(
        string $value,
        NumericVersion $from,
        HyphenatedVersionRangeSeparator $separator,
        NumericVersion $to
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
            $from = NumericVersion::fromString($matches['from']);
        } catch (InvalidNumericVersion $invalidNumericVersion) {
            throw InvalidHyphenatedVersionRange::notRecognizedByComposer($value);
        }

        try {
            $to = NumericVersion::fromString($matches['to']);
        } catch (InvalidNumericVersion $invalidNumericVersion) {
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

    public function from(): NumericVersion
    {
        return $this->from;
    }

    public function separator(): HyphenatedVersionRangeSeparator
    {
        return $this->separator;
    }

    public function to(): NumericVersion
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
