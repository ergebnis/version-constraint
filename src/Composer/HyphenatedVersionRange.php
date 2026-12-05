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
    private string $value;
    private Version $from;
    private string $separator;
    private Version $to;

    private function __construct(
        string $value,
        Version $from,
        string $separator,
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
        if (1 !== \preg_match('{^(?P<from>' . Pattern::VERSION . ')(?P<separator> +- +)(?P<to>' . Pattern::VERSION . ')$}i', $value, $matches)) {
            throw InvalidHyphenatedVersionRange::notRecognizedByComposer($value);
        }

        try {
            $from = Version::fromString($matches['from']);
            $to = Version::fromString($matches['to']);
        } catch (InvalidVersion $invalidVersion) {
            throw InvalidHyphenatedVersionRange::notRecognizedByComposer($value);
        }

        return new self(
            $value,
            $from,
            $matches['separator'],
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

    public function separator(): string
    {
        return $this->separator;
    }

    public function to(): Version
    {
        return $this->to;
    }

    public function intervals(): Intervals
    {
        return IntervalsFactory::fromSingleVersionConstraint($this);
    }

    /**
     * @throws InvalidHyphenatedVersionRange
     */
    public function withFrom(Version $from): self
    {
        return self::fromString($from->toString() . $this->separator . $this->to->toString() . $this->tail());
    }

    /**
     * @throws InvalidHyphenatedVersionRange
     */
    public function withTo(Version $to): self
    {
        return self::fromString($this->from->toString() . $this->separator . $to->toString() . $this->tail());
    }

    private function tail(): string
    {
        return \substr(
            $this->value,
            \strlen($this->from->toString()) + \strlen($this->separator) + \strlen($this->to->toString()),
        );
    }
}
