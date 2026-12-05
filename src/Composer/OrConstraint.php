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

final class OrConstraint implements Constraint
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
        return self::join(
            $this->andConstraints,
            $this->separators,
        );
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

    public function intervals(): Intervals
    {
        return IntervalsFactory::fromOrConstraint($this);
    }

    /**
     * @throws InvalidOrConstraint
     * @throws InvalidSeparator
     * @throws InvalidSeparatorCount
     */
    public function withSeparators(string ...$separators): self
    {
        $list = [];

        foreach ($separators as $separator) {
            if (1 !== \preg_match('{^\s*\|\|?\s*$}', $separator)) {
                throw InvalidSeparator::notAnOrSeparator($separator);
            }

            $list[] = $separator;
        }

        if (\count($list) !== \count($this->andConstraints) - 1) {
            throw InvalidSeparatorCount::notOneLessThanOperands(
                \count($list),
                \count($this->andConstraints),
            );
        }

        return self::fromString(self::join(
            $this->andConstraints,
            $list,
        ));
    }

    /**
     * @throws InvalidOrConstraint
     */
    public function withAndConstraints(
        AndConstraint $andConstraint,
        AndConstraint ...$andConstraints
    ): self {
        $list = [
            $andConstraint,
        ];

        foreach ($andConstraints as $item) {
            $list[] = $item;
        }

        $value = self::join(
            $list,
            $this->separators,
        );

        $changed = self::fromString($value);

        if (\count($changed->andConstraints) !== \count($list)) {
            throw InvalidOrConstraint::changesStructureWhenPrinted($value);
        }

        return $changed;
    }

    /**
     * @param list<AndConstraint> $andConstraints
     * @param array<int, string>  $separators
     */
    private static function join(
        array $andConstraints,
        array $separators
    ): string {
        $value = '';

        foreach ($andConstraints as $index => $andConstraint) {
            if (0 < $index) {
                $separator = ' || ';

                if (\array_key_exists($index - 1, $separators)) {
                    $separator = $separators[$index - 1];
                }

                $value .= $separator;
            }

            $value .= $andConstraint->toString();
        }

        return $value;
    }
}
