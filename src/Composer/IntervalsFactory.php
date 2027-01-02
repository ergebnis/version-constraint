<?php

declare(strict_types=1);

/**
 * Copyright (c) 2023 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/version-constraint
 */

namespace Ergebnis\VersionConstraint\Composer;

/**
 * @internal
 *
 * @see https://github.com/composer/semver/blob/3.6.0/src/VersionParser.php
 * @see https://github.com/composer/semver/blob/3.6.0/src/Intervals.php
 */
final class IntervalsFactory
{
    private const OPERATOR_SORT_ORDER = [
        '<' => -2,
        '<=' => 3,
        '>' => 2,
        '>=' => -3,
    ];
    private const PATTERN_ANY = '{^(v)?[xX*](\.[xX*])*$}i';
    private const PATTERN_CARET = '{^\^' . Pattern::NUMERIC_VERSION . '($)}i';
    private const PATTERN_COMPARISON = '{^(<>|!=|>=?|<=?|==?)?\s*(.*)}';
    private const PATTERN_HYPHEN = '{^(?P<from>' . Pattern::NUMERIC_VERSION . ') +- +(?P<to>' . Pattern::NUMERIC_VERSION . ')($)}i';
    private const PATTERN_MODIFIER_SUFFIX = '/-' . Pattern::MODIFIER . '$/i';
    private const PATTERN_TILDE = '{^~>?' . Pattern::NUMERIC_VERSION . '$}i';
    private const PATTERN_UNSTABLE = '{-(?:alpha|beta|RC|dev)}';
    private const PATTERN_WILDCARD = '{^v?(\d++)(?:\.(\d++))?(?:\.(\d++))?(?:\.[xX*])++$}';

    public static function fromSingleVersionConstraint(SingleVersionConstraint $singleVersionConstraint): Intervals
    {
        return self::conjunction(...self::itemsOf(
            $singleVersionConstraint,
            '',
        ));
    }

    public static function fromAndConstraint(AndConstraint $andConstraint): Intervals
    {
        $items = [];

        foreach ($andConstraint->singleVersionConstraints() as $singleVersionConstraint) {
            $items = \array_merge(
                $items,
                self::itemsOf(
                    $singleVersionConstraint,
                    '',
                ),
            );
        }

        return self::conjunction(...$items);
    }

    public static function fromOrConstraint(OrConstraint $orConstraint): Intervals
    {
        $groups = [];

        foreach ($orConstraint->andConstraints() as $andConstraint) {
            $groups[] = self::fromAndConstraint($andConstraint);
        }

        return self::disjunction(...$groups);
    }

    public static function intersection(
        Intervals $one,
        Intervals $two
    ): Intervals {
        return self::conjunction(
            $one,
            $two,
        );
    }

    /**
     * @return non-empty-list<Intervals>
     */
    private static function itemsOf(
        SingleVersionConstraint $singleVersionConstraint,
        string $stabilityModifier
    ): array {
        if ($singleVersionConstraint instanceof InlineAliasVersionConstraint) {
            return self::itemsOf(
                $singleVersionConstraint->aliased(),
                $stabilityModifier,
            );
        }

        if ($singleVersionConstraint instanceof StabilityFlagVersionConstraint) {
            $constraint = $singleVersionConstraint->constraint();

            if ('' === $constraint->toString()) {
                return [
                    self::matchAll(),
                ];
            }

            $stabilityFlag = $singleVersionConstraint->stabilityFlag()->toString();

            if ('stable' === $stabilityFlag) {
                $stabilityFlag = '';
            }

            return self::itemsOf(
                $constraint,
                $stabilityFlag,
            );
        }

        if ($singleVersionConstraint instanceof CommitReferenceVersionConstraint) {
            return self::itemsOf(
                $singleVersionConstraint->constraint(),
                $stabilityModifier,
            );
        }

        $value = $singleVersionConstraint->toString();

        if ($singleVersionConstraint instanceof AnyVersionConstraint) {
            return self::itemsOfAny($value);
        }

        if ($singleVersionConstraint instanceof TildeVersionRange) {
            return self::itemsOfTilde($value);
        }

        if ($singleVersionConstraint instanceof CaretVersionRange) {
            return self::itemsOfCaret($value);
        }

        if ($singleVersionConstraint instanceof WildcardVersionRange) {
            return self::itemsOfWildcard($value);
        }

        if ($singleVersionConstraint instanceof HyphenatedVersionRange) {
            return self::itemsOfHyphen($value);
        }

        return self::itemsOfComparison(
            $singleVersionConstraint,
            $stabilityModifier,
        );
    }

    /**
     * @return non-empty-list<Intervals>
     */
    private static function itemsOfAny(string $value): array
    {
        $matches = self::matches(
            self::PATTERN_ANY,
            $value,
        );

        if (!self::isEmpty($matches, 1)) {
            return [
                self::single(
                    '>=',
                    '0.0.0.0-dev',
                ),
            ];
        }

        if (!self::isEmpty($matches, 2)) {
            return [
                self::single(
                    '>=',
                    '0.0.0.0-dev',
                ),
            ];
        }

        return [
            self::matchAll(),
        ];
    }

    /**
     * @return non-empty-list<Intervals>
     */
    private static function itemsOfTilde(string $value): array
    {
        $matches = self::matches(
            self::PATTERN_TILDE,
            $value,
        );

        $position = 1;

        $indexes = [
            4,
            3,
            2,
        ];

        foreach ($indexes as $index) {
            if (
                \array_key_exists($index, $matches)
                && '' !== $matches[$index]
            ) {
                $position = $index;

                break;
            }
        }

        if (!self::isEmpty($matches, 8)) {
            ++$position;
        }

        $stabilitySuffix = self::stabilitySuffix(
            $matches,
            5,
            7,
            8,
        );

        $low = self::normalize(\substr(
            $value . $stabilitySuffix,
            1,
        ));

        $high = self::manipulateVersionString(
            $matches,
            \max(
                1,
                $position - 1,
            ),
            1,
        );

        $high .= '-dev';

        return [
            self::single(
                '>=',
                $low,
            ),
            self::single(
                '<',
                $high,
            ),
        ];
    }

    /**
     * @return non-empty-list<Intervals>
     */
    private static function itemsOfCaret(string $value): array
    {
        $matches = self::matches(
            self::PATTERN_CARET,
            $value,
        );

        $position = 3;

        if (
            '0' !== $matches[1]
            || '' === self::part($matches, 2)
        ) {
            $position = 1;
        } elseif (
            '0' !== self::part($matches, 2)
            || '' === self::part($matches, 3)
        ) {
            $position = 2;
        }

        $stabilitySuffix = self::stabilitySuffix(
            $matches,
            5,
            7,
            8,
        );

        $low = self::normalize(\substr(
            $value . $stabilitySuffix,
            1,
        ));

        $high = self::manipulateVersionString(
            $matches,
            $position,
            1,
        );

        $high .= '-dev';

        return [
            self::single(
                '>=',
                $low,
            ),
            self::single(
                '<',
                $high,
            ),
        ];
    }

    /**
     * @return non-empty-list<Intervals>
     */
    private static function itemsOfWildcard(string $value): array
    {
        $matches = self::matches(
            self::PATTERN_WILDCARD,
            $value,
        );

        $position = 1;

        $indexes = [
            3,
            2,
        ];

        foreach ($indexes as $index) {
            if ('' !== self::part($matches, $index)) {
                $position = $index;

                break;
            }
        }

        $low = self::manipulateVersionString(
            $matches,
            $position,
            0,
        );

        $low .= '-dev';

        $high = self::manipulateVersionString(
            $matches,
            $position,
            1,
        );

        $high .= '-dev';

        if ('0.0.0.0-dev' === $low) {
            return [
                self::single(
                    '<',
                    $high,
                ),
            ];
        }

        return [
            self::single(
                '>=',
                $low,
            ),
            self::single(
                '<',
                $high,
            ),
        ];
    }

    /**
     * @return non-empty-list<Intervals>
     */
    private static function itemsOfHyphen(string $value): array
    {
        $matches = self::matches(
            self::PATTERN_HYPHEN,
            $value,
        );

        $stabilitySuffix = self::stabilitySuffix(
            $matches,
            6,
            8,
            9,
        );

        $low = self::normalize($matches['from']) . $stabilitySuffix;

        if (!self::isEmptyExceptZero($matches, 13)) {
            return [
                self::single(
                    '>=',
                    $low,
                ),
                self::single(
                    '<=',
                    self::normalize($matches['to']),
                ),
            ];
        }

        if (!self::isEmpty($matches, 15)) {
            return [
                self::single(
                    '>=',
                    $low,
                ),
                self::single(
                    '<=',
                    self::normalize($matches['to']),
                ),
            ];
        }

        if (!self::isEmpty($matches, 17)) {
            return [
                self::single(
                    '>=',
                    $low,
                ),
                self::single(
                    '<=',
                    self::normalize($matches['to']),
                ),
            ];
        }

        if (!self::isEmpty($matches, 18)) {
            return [
                self::single(
                    '>=',
                    $low,
                ),
                self::single(
                    '<=',
                    self::normalize($matches['to']),
                ),
            ];
        }

        $highMatches = [
            '',
            self::part(
                $matches,
                11,
            ),
            self::part(
                $matches,
                12,
            ),
        ];

        $position = 2;

        if (self::isEmptyExceptZero($matches, 12)) {
            $position = 1;
        }

        $high = self::manipulateVersionString(
            $highMatches,
            $position,
            1,
        );

        $high .= '-dev';

        return [
            self::single(
                '>=',
                $low,
            ),
            self::single(
                '<',
                $high,
            ),
        ];
    }

    /**
     * @return non-empty-list<Intervals>
     */
    private static function itemsOfComparison(
        SingleVersionConstraint $singleVersionConstraint,
        string $stabilityModifier
    ): array {
        $value = $singleVersionConstraint->toString();

        $matches = self::matches(
            self::PATTERN_COMPARISON,
            $value,
        );

        $version = Comparison::fromString($value)->version()->toNormalizedVersion()->toString();

        $operator = $matches[1];

        if ('' === $operator) {
            $operator = '=';
        }

        if (
            '==' !== $operator
            && '=' !== $operator
            && '' !== $stabilityModifier
            && self::isStable($version)
        ) {
            $version .= '-' . $stabilityModifier;
        } elseif (
            (
                '<' === $operator
                || '>=' === $operator
            )
            && 1 !== \preg_match(self::PATTERN_MODIFIER_SUFFIX, $matches[2])
        ) {
            $version .= '-dev';
        }

        $operators = [
            '<>' => '!=',
            '=' => '==',
        ];

        if (\array_key_exists($operator, $operators)) {
            $operator = $operators[$operator];
        }

        return [
            self::single(
                $operator,
                $version,
            ),
        ];
    }

    /**
     * @return array<int|string, string>
     */
    private static function matches(
        string $pattern,
        string $value
    ): array {
        if (1 !== \preg_match($pattern, $value, $matches)) {
            return [];
        }

        return $matches;
    }

    private static function matchAll(): Intervals
    {
        return Intervals::create(
            NumericIntervals::any(),
            Branches::any(),
        );
    }

    private static function single(
        string $operator,
        string $version
    ): Intervals {
        $normalizedVersion = NormalizedVersion::fromString($version);

        if (0 === \strpos($version, 'dev-')) {
            if ('!=' === $operator) {
                return Intervals::create(
                    NumericIntervals::any(),
                    Branches::excluding(Branch::fromString($version)),
                );
            }

            if ('==' === $operator) {
                return Intervals::create(
                    NumericIntervals::none(),
                    Branches::including(Branch::fromString($version)),
                );
            }

            return Intervals::create(
                NumericIntervals::none(),
                Branches::none(),
            );
        }

        if ('>' === $operator[0]) {
            return Intervals::create(
                NumericIntervals::create(NumericInterval::create(
                    Bound::create(
                        BoundOperator::fromString($operator),
                        $normalizedVersion,
                    ),
                    Bound::positiveInfinity(),
                )),
                Branches::none(),
            );
        }

        if ('<' === $operator[0]) {
            if (
                '<' === $operator
                && '0.0.0.0-dev' === $version
            ) {
                return Intervals::create(
                    NumericIntervals::none(),
                    Branches::none(),
                );
            }

            return Intervals::create(
                NumericIntervals::create(NumericInterval::create(
                    Bound::zero(),
                    Bound::create(
                        BoundOperator::fromString($operator),
                        $normalizedVersion,
                    ),
                )),
                Branches::none(),
            );
        }

        if ('!=' === $operator) {
            return Intervals::create(
                NumericIntervals::create(
                    NumericInterval::create(
                        Bound::zero(),
                        Bound::create(
                            BoundOperator::fromString('<'),
                            $normalizedVersion,
                        ),
                    ),
                    NumericInterval::create(
                        Bound::create(
                            BoundOperator::fromString('>'),
                            $normalizedVersion,
                        ),
                        Bound::positiveInfinity(),
                    ),
                ),
                Branches::any(),
            );
        }

        return Intervals::create(
            NumericIntervals::create(NumericInterval::create(
                Bound::create(
                    BoundOperator::fromString('>='),
                    $normalizedVersion,
                ),
                Bound::create(
                    BoundOperator::fromString('<='),
                    $normalizedVersion,
                ),
            )),
            Branches::none(),
        );
    }

    private static function conjunction(Intervals ...$groups): Intervals
    {
        return self::combine(
            true,
            ...$groups,
        );
    }

    private static function disjunction(Intervals ...$groups): Intervals
    {
        return self::combine(
            false,
            ...$groups,
        );
    }

    private static function combine(
        bool $isConjunctive,
        Intervals ...$groups
    ): Intervals {
        if (1 === \count($groups)) {
            return $groups[0];
        }

        $names = [];
        $exclude = $isConjunctive;

        foreach ($groups as $group) {
            $branches = $group->branches();

            if ($isConjunctive) {
                if ($branches->isExclusive()) {
                    if ($exclude) {
                        $names = \array_merge(
                            $names,
                            self::names($branches),
                        );
                    } else {
                        $names = \array_diff(
                            $names,
                            self::names($branches),
                        );
                    }
                } elseif ($exclude) {
                    $names = \array_diff(
                        self::names($branches),
                        $names,
                    );
                    $exclude = false;
                } else {
                    $names = \array_intersect(
                        $names,
                        self::names($branches),
                    );
                }

                continue;
            }

            if ($branches->isExclusive()) {
                if ($exclude) {
                    $names = \array_intersect(
                        $names,
                        self::names($branches),
                    );
                } else {
                    $exclude = true;
                    $names = \array_diff(
                        self::names($branches),
                        $names,
                    );
                }
            } elseif ($exclude) {
                $names = \array_diff(
                    $names,
                    self::names($branches),
                );
            } else {
                $names = \array_merge(
                    $names,
                    self::names($branches),
                );
            }
        }

        $values = \array_map(static function (string $name): Branch {
            return Branch::fromString($name);
        }, $names);

        $branches = Branches::including(...$values);

        if ($exclude) {
            $branches = Branches::excluding(...$values);
        }

        $borders = [];

        foreach ($groups as $group) {
            foreach ($group->numericIntervals()->values() as $interval) {
                $borders[] = [
                    'bound' => $interval->start(),
                    'side' => 'start',
                ];
                $borders[] = [
                    'bound' => $interval->end(),
                    'side' => 'end',
                ];
            }
        }

        \usort($borders, static function (array $a, array $b): int {
            $order = $a['bound']->version()->compare($b['bound']->version());

            if (0 === $order) {
                return self::OPERATOR_SORT_ORDER[$a['bound']->operator()->toString()] - self::OPERATOR_SORT_ORDER[$b['bound']->operator()->toString()];
            }

            return $order;
        });

        $activationThreshold = 1;

        if ($isConjunctive) {
            $activationThreshold = \count($groups);
        }

        $activeIntervals = 0;
        $numericIntervals = [];
        $start = null;

        foreach ($borders as $border) {
            if ('start' === $border['side']) {
                ++$activeIntervals;
            } else {
                --$activeIntervals;
            }

            if (
                !$start instanceof Bound
                && $activeIntervals >= $activationThreshold
            ) {
                $start = $border['bound'];

                continue;
            }

            if (
                $start instanceof Bound
                && $activeIntervals < $activationThreshold
            ) {
                $end = $border['bound'];

                if (
                    0 !== $start->version()->compare($end->version())
                    || ('>' !== $start->operator()->toString() || '<=' !== $end->operator()->toString())
                    && ('>=' !== $start->operator()->toString() || '<' !== $end->operator()->toString())
                ) {
                    $numericIntervals[] = NumericInterval::create(
                        $start,
                        $end,
                    );
                }

                $start = null;
            }
        }

        return Intervals::create(
            NumericIntervals::create(...$numericIntervals),
            $branches,
        );
    }

    /**
     * @param array<int|string, string> $matches
     */
    private static function stabilitySuffix(
        array $matches,
        int $stabilityIndex,
        int $devIndex,
        int $branchIndex
    ): string {
        if (
            self::isEmpty($matches, $stabilityIndex)
            && self::isEmpty($matches, $devIndex)
            && self::isEmpty($matches, $branchIndex)
        ) {
            return '-dev';
        }

        return '';
    }

    /**
     * @param array<int|string, string> $matches
     */
    private static function manipulateVersionString(
        array $matches,
        int $position,
        int $increment
    ): string {
        $parts = [];

        for ($index = 1; 4 >= $index; ++$index) {
            $parts[$index] = self::part(
                $matches,
                $index,
            );

            if ($index > $position) {
                $parts[$index] = '0';
            } elseif (
                $index === $position
                && 0 !== $increment
            ) {
                $parts[$index] = self::increment(
                    (int) $parts[$index],
                    $increment,
                );
            }
        }

        return \implode(
            '.',
            $parts,
        );
    }

    private static function increment(
        int $value,
        int $increment
    ): string {
        return (string) ($value + $increment);
    }

    private static function normalize(string $value): string
    {
        $version = Version::fromString(\trim($value));

        return $version->toNormalizedVersion()->toString();
    }

    private static function isStable(string $version): bool
    {
        if (1 === \preg_match(self::PATTERN_UNSTABLE, $version)) {
            return false;
        }

        return true;
    }

    /**
     * @param array<int|string, string> $matches
     */
    private static function part(
        array $matches,
        int $index
    ): string {
        if (!\array_key_exists($index, $matches)) {
            return '';
        }

        return $matches[$index];
    }

    /**
     * @param array<int|string, string> $matches
     */
    private static function isEmpty(
        array $matches,
        int $index
    ): bool {
        $part = self::part(
            $matches,
            $index,
        );

        return \in_array(
            $part,
            [
                '',
                '0',
            ],
            true,
        );
    }

    /**
     * @param array<int|string, string> $matches
     */
    private static function isEmptyExceptZero(
        array $matches,
        int $index
    ): bool {
        $part = self::part(
            $matches,
            $index,
        );

        if ('' === $part) {
            return true;
        }

        return false;
    }

    /**
     * @return list<string>
     */
    private static function names(Branches $branches): array
    {
        return \array_map(static function (Branch $branch): string {
            return $branch->toString();
        }, $branches->values());
    }
}
