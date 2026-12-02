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

final class AndConstraint implements Constraint
{
    /**
     * @var list<SingleVersionConstraint>
     */
    private array $singleVersionConstraints;

    /**
     * @var list<string>
     */
    private array $separators;

    /**
     * @param list<SingleVersionConstraint> $singleVersionConstraints
     * @param list<string>                  $separators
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
                $separators[] = $part;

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
        return self::join(
            $this->singleVersionConstraints,
            $this->separators,
        );
    }

    /**
     * @return list<SingleVersionConstraint>
     */
    public function singleVersionConstraints(): array
    {
        return $this->singleVersionConstraints;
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
        return IntervalsFactory::fromAndConstraint($this);
    }

    /**
     * @throws InvalidAndConstraint
     * @throws InvalidSeparator
     * @throws InvalidSeparatorCount
     */
    public function withSeparators(string ...$separators): self
    {
        $list = [];

        foreach ($separators as $separator) {
            if (1 !== \preg_match('{^ *[, ] *$}', $separator)) {
                throw InvalidSeparator::notAnAndSeparator($separator);
            }

            $list[] = $separator;
        }

        if (\count($list) !== \count($this->singleVersionConstraints) - 1) {
            throw InvalidSeparatorCount::notOneLessThanOperands(
                \count($list),
                \count($this->singleVersionConstraints),
            );
        }

        return self::fromString(self::join(
            $this->singleVersionConstraints,
            $list,
        ));
    }

    /**
     * @throws InvalidAndConstraint
     */
    public function withSingleVersionConstraints(
        SingleVersionConstraint $singleVersionConstraint,
        SingleVersionConstraint ...$singleVersionConstraints
    ): self {
        $list = [
            $singleVersionConstraint,
        ];

        foreach ($singleVersionConstraints as $item) {
            $list[] = $item;
        }

        $value = self::join(
            $list,
            $this->separators,
        );

        $changed = self::fromString($value);

        if (\count($changed->singleVersionConstraints) !== \count($list)) {
            throw InvalidAndConstraint::changesStructureWhenPrinted($value);
        }

        return $changed;
    }

    /**
     * @param list<SingleVersionConstraint> $singleVersionConstraints
     * @param array<int, string>            $separators
     */
    private static function join(
        array $singleVersionConstraints,
        array $separators
    ): string {
        $value = '';

        foreach ($singleVersionConstraints as $index => $singleVersionConstraint) {
            if (0 < $index) {
                $separator = ' ';

                if (\array_key_exists($index - 1, $separators)) {
                    $separator = $separators[$index - 1];
                }

                $value .= $separator;
            }

            $value .= $singleVersionConstraint->toString();
        }

        return $value;
    }
}
