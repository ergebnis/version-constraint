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

    public function mostSpecificVersionConstraint(): VersionConstraint
    {
        if (1 !== \count($this->andConstraints)) {
            return $this;
        }

        return $this->andConstraints[0]->mostSpecificVersionConstraint();
    }

    public function withSeparator(OrSeparator $separator): self
    {
        $separators = \array_fill(
            0,
            \count($this->separators),
            $separator,
        );

        return new self(
            $this->andConstraints,
            $separators,
        );
    }

    /**
     * @throws InvalidOrConstraint
     */
    public function withAndConstraints(AndConstraint ...$andConstraints): self
    {
        if ([] === $andConstraints) {
            throw InvalidOrConstraint::withoutAndConstraints();
        }

        $list = [];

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
     * @throws InvalidAndConstraintPreference
     */
    public function withoutRedundantAndConstraints(AndConstraintPreference $andConstraintPreference): self
    {
        $andConstraints = [];
        $separators = [];

        foreach ($this->andConstraints as $index => $andConstraint) {
            if ($this->isRedundant($index, $andConstraintPreference)) {
                continue;
            }

            if ([] !== $andConstraints) {
                $separators[] = $this->separators[$index - 1];
            }

            $andConstraints[] = $andConstraint;
        }

        if (\count($andConstraints) === \count($this->andConstraints)) {
            return $this;
        }

        return new self(
            $andConstraints,
            $separators,
        );
    }

    public function withSortedAndConstraints(SortDirection $sortDirection): self
    {
        $compare = static function (AndConstraint $a, AndConstraint $b): int {
            return self::compareAndConstraints(
                $a,
                $b,
            );
        };

        if ($sortDirection->equals(SortDirection::descending())) {
            $compare = static function (AndConstraint $a, AndConstraint $b): int {
                return self::compareAndConstraints(
                    $b,
                    $a,
                );
            };
        }

        $andConstraints = $this->andConstraints;

        \usort($andConstraints, $compare);

        if ($andConstraints === $this->andConstraints) {
            return $this;
        }

        return new self(
            $andConstraints,
            $this->separators,
        );
    }

    private static function compareAndConstraints(
        AndConstraint $a,
        AndConstraint $b
    ): int {
        $result = $a->intervals()->compare($b->intervals());

        if (0 !== $result) {
            return $result;
        }

        return \strcmp(
            $a->toString(),
            $b->toString(),
        );
    }

    /**
     * @param list<AndConstraint>     $andConstraints
     * @param array<int, OrSeparator> $separators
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
                    $separator = $separators[$index - 1]->toString();
                }

                $value .= $separator;
            }

            $value .= $andConstraint->toString();
        }

        return $value;
    }

    /**
     * @throws InvalidAndConstraintPreference
     */
    private function isRedundant(
        int $index,
        AndConstraintPreference $andConstraintPreference
    ): bool {
        $andConstraint = $this->andConstraints[$index];

        if (self::hasInlineAlias($andConstraint)) {
            return false;
        }

        $intervals = $andConstraint->intervals();
        $explicitStabilities = self::explicitStabilities($andConstraint);
        $inferredStability = self::inferredStability($andConstraint);

        $equivalentAndConstraints = [];

        foreach ($this->andConstraints as $otherAndConstraint) {
            $otherIntervals = $otherAndConstraint->intervals();

            if (!$intervals->isSubsetOf($otherIntervals)) {
                continue;
            }

            $otherExplicitStabilities = self::explicitStabilities($otherAndConstraint);

            if (!self::isAtLeastAsUnstable($otherExplicitStabilities, $explicitStabilities)) {
                continue;
            }

            $otherInferredStability = self::inferredStability($otherAndConstraint);

            if (0 > $otherInferredStability->compare($inferredStability)) {
                continue;
            }

            if (!$intervals->equals($otherIntervals)) {
                return true;
            }

            if (!self::isAtLeastAsUnstable($explicitStabilities, $otherExplicitStabilities)) {
                return true;
            }

            if (0 < $otherInferredStability->compare($inferredStability)) {
                return true;
            }

            if (self::hasInlineAlias($otherAndConstraint)) {
                return true;
            }

            $equivalentAndConstraints[] = $otherAndConstraint;
        }

        if (1 === \count($equivalentAndConstraints)) {
            return false;
        }

        $preferredAndConstraint = $andConstraintPreference->preferred(...$equivalentAndConstraints);

        if (!\in_array($preferredAndConstraint, $equivalentAndConstraints, true)) {
            throw InvalidAndConstraintPreference::returnedAndConstraintThatWasNotPassed($andConstraintPreference);
        }

        return $preferredAndConstraint !== $andConstraint;
    }

    private static function hasInlineAlias(AndConstraint $andConstraint): bool
    {
        foreach ($andConstraint->singleVersionConstraints() as $singleVersionConstraint) {
            if ($singleVersionConstraint instanceof InlineAliasVersionConstraint) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return list<Stability>
     */
    private static function explicitStabilities(AndConstraint $andConstraint): array
    {
        $explicitStabilities = [];

        foreach ($andConstraint->singleVersionConstraints() as $singleVersionConstraint) {
            if ($singleVersionConstraint instanceof StabilityFlagVersionConstraint) {
                $explicitStabilities[] = $singleVersionConstraint->stabilityFlag()->toStability();
            }
        }

        return self::sort($explicitStabilities);
    }

    /**
     * @param list<Stability> $one
     * @param list<Stability> $two
     */
    private static function isAtLeastAsUnstable(
        array $one,
        array $two
    ): bool {
        if ([] === $two) {
            return true;
        }

        if ([] === $one) {
            return false;
        }

        return 0 <= \end($one)->compare(\end($two));
    }

    private static function inferredStability(AndConstraint $andConstraint): Stability
    {
        $inferredStabilities = [
            Stability::stable(),
        ];

        foreach ($andConstraint->singleVersionConstraints() as $singleVersionConstraint) {
            $value = $singleVersionConstraint->toString();

            if (1 === \preg_match('{^(?P<version>[^,\s@]+) as .+$}', $value, $matches)) {
                $value = $matches['version'];
            }

            if (1 === \preg_match('{^[^,\s@]+$}', $value)) {
                $inferredStabilities[] = self::parseStability($value);
            }
        }

        $inferredStabilities = self::sort($inferredStabilities);

        return $inferredStabilities[\count($inferredStabilities) - 1];
    }

    /**
     * @param list<Stability> $stabilities
     *
     * @return list<Stability>
     */
    private static function sort(array $stabilities): array
    {
        \usort($stabilities, static function (Stability $one, Stability $two): int {
            return $one->compare($two);
        });

        return $stabilities;
    }

    private static function parseStability(string $value): Stability
    {
        if (1 === \preg_match('{^(?P<version>[^#]*)#.+$}', $value, $matches)) {
            $value = $matches['version'];
        }

        if (0 === \strpos($value, 'dev-')) {
            return Stability::dev();
        }

        if (1 === \preg_match('{(?:[._-]?(?P<modifier>stable|beta|b|rc|alpha|a|patch|pl|p)(?:[.-]?\d+)*+)?(?P<dev>[.-]?dev)?(?:\+.*)?$}', \strtolower($value), $matches, \PREG_UNMATCHED_AS_NULL)) {
            if (null !== $matches['dev']) {
                return Stability::dev();
            }

            if (
                'beta' === $matches['modifier']
                || 'b' === $matches['modifier']
            ) {
                return Stability::beta();
            }

            if (
                'alpha' === $matches['modifier']
                || 'a' === $matches['modifier']
            ) {
                return Stability::alpha();
            }

            if ('rc' === $matches['modifier']) {
                return Stability::rc();
            }
        }

        return Stability::stable();
    }
}
