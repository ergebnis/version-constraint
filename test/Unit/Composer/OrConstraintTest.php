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

namespace Ergebnis\VersionConstraint\Test\Unit\Composer;

use Ergebnis\VersionConstraint\Composer;
use PHPUnit\Framework;

/**
 * @covers \Ergebnis\VersionConstraint\Composer\OrConstraint
 *
 * @uses \Ergebnis\VersionConstraint\Composer\AndConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\AndSeparator
 * @uses \Ergebnis\VersionConstraint\Composer\AnyVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\CaretVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\CommitReference
 * @uses \Ergebnis\VersionConstraint\Composer\CommitReferenceVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\Comparison
 * @uses \Ergebnis\VersionConstraint\Composer\ComparisonOperator
 * @uses \Ergebnis\VersionConstraint\Composer\DefaultAndConstraintPreference
 * @uses \Ergebnis\VersionConstraint\Composer\ExactVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\GreaterThanOrEqualVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\GreaterThanVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\HyphenatedVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\HyphenatedVersionRangeSeparator
 * @uses \Ergebnis\VersionConstraint\Composer\InlineAlias
 * @uses \Ergebnis\VersionConstraint\Composer\InlineAliasSeparator
 * @uses \Ergebnis\VersionConstraint\Composer\InlineAliasVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidAndConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidAndConstraintPreference
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidOrConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\LessThanOrEqualVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\LessThanVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\NotEqualVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\OrConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\OrSeparator
 * @uses \Ergebnis\VersionConstraint\Composer\SingleVersionConstraintParser
 * @uses \Ergebnis\VersionConstraint\Composer\SortDirection
 * @uses \Ergebnis\VersionConstraint\Composer\StabilityFlag
 * @uses \Ergebnis\VersionConstraint\Composer\StabilityFlagVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\TildeVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\Version
 * @uses \Ergebnis\VersionConstraint\Composer\WildcardVersionRange
 */
final class OrConstraintTest extends Framework\TestCase
{
    /**
     * @dataProvider provideValueThatIsNotAnOrConstraint
     */
    public function testFromStringThrowsInvalidOrConstraintWhenValueIsNotAnOrConstraint(string $value): void
    {
        $this->expectException(Composer\InvalidOrConstraint::class);

        Composer\OrConstraint::fromString($value);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsNotAnOrConstraint(): iterable
    {
        $values = [
            'invalid-and-constraint' => '^1.0 || foo',
            'leading' => ' ^1.0 || ^2.0',
            'trailing' => '^1.0 || ^2.0 ',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    public function testFromStringReturnsOrConstraintWithAndConstraintsAndSeparators(): void
    {
        $orConstraint = Composer\OrConstraint::fromString('>=1.0 <1.5 || ^2.0|^3.0');

        $andConstraints = \array_map(static function (Composer\AndConstraint $andConstraint): string {
            return $andConstraint->toString();
        }, $orConstraint->andConstraints());

        $expectedAndConstraints = [
            '>=1.0 <1.5',
            '^2.0',
            '^3.0',
        ];

        $expectedSeparators = [
            Composer\OrSeparator::fromString(' || '),
            Composer\OrSeparator::fromString('|'),
        ];

        self::assertSame('>=1.0 <1.5 || ^2.0|^3.0', $orConstraint->toString());
        self::assertSame($expectedAndConstraints, $andConstraints);
        self::assertEquals($expectedSeparators, $orConstraint->separators());
    }

    public function testMostSpecificVersionConstraintReturnsOrConstraintWhenOrConstraintHasMultipleAndConstraints(): void
    {
        $orConstraint = Composer\OrConstraint::fromString('^1.0 || ^2.0');

        self::assertSame($orConstraint, $orConstraint->mostSpecificVersionConstraint());
    }

    public function testMostSpecificVersionConstraintReturnsAndConstraintWhenOrConstraintHasOneAndConstraintWithMultipleSingleVersionConstraints(): void
    {
        $orConstraint = Composer\OrConstraint::fromString('>=1.0 <2.0');

        self::assertEquals(Composer\AndConstraint::fromString('>=1.0 <2.0'), $orConstraint->mostSpecificVersionConstraint());
    }

    public function testMostSpecificVersionConstraintReturnsSingleVersionConstraintWhenOrConstraintHasOneAndConstraintWithOneSingleVersionConstraint(): void
    {
        $orConstraint = Composer\OrConstraint::fromString('^1.0');

        self::assertEquals(Composer\CaretVersionRange::fromString('^1.0'), $orConstraint->mostSpecificVersionConstraint());
    }

    public function testWithSeparatorReturnsOrConstraintWithSeparatorAtEveryPosition(): void
    {
        $orConstraint = Composer\OrConstraint::fromString('^4.0 || ^5.0|^6.0');

        $orSeparator = Composer\OrSeparator::fromString('||');

        $mutated = $orConstraint->withSeparator($orSeparator);

        self::assertNotSame($orConstraint, $mutated);
        self::assertEquals(Composer\OrConstraint::fromString('^4.0||^5.0||^6.0'), $mutated);
    }

    public function testWithSeparatorReturnsOrConstraintWhenOrConstraintHasOneAndConstraint(): void
    {
        $orConstraint = Composer\OrConstraint::fromString('^4.0');

        $orSeparator = Composer\OrSeparator::fromString('||');

        $mutated = $orConstraint->withSeparator($orSeparator);

        self::assertNotSame($orConstraint, $mutated);
        self::assertEquals(Composer\OrConstraint::fromString('^4.0'), $mutated);
    }

    public function testWithSeparatorReturnsOrConstraintWithEqualIntervals(): void
    {
        $orConstraint = Composer\OrConstraint::fromString('^4.0 || ^5.0|^6.0');

        $separator = Composer\OrSeparator::fromString('||');

        $mutated = $orConstraint->withSeparator($separator);

        self::assertTrue($mutated->intervals()->equals($orConstraint->intervals()));
    }

    public function testWithAndConstraintsThrowsInvalidOrConstraintWhenAndConstraintsAreMissing(): void
    {
        $orConstraint = Composer\OrConstraint::fromString('^2.0');

        $this->expectException(Composer\InvalidOrConstraint::class);
        $this->expectExceptionMessage('An or-constraint requires at least one and-constraint.');

        $orConstraint->withAndConstraints();
    }

    public function testWithAndConstraintsThrowsInvalidOrConstraintWhenPrintedValueHasDifferentStructure(): void
    {
        $orConstraint = Composer\OrConstraint::fromString('^2.0');

        $this->expectException(Composer\InvalidOrConstraint::class);

        $orConstraint->withAndConstraints(
            Composer\AndConstraint::fromString('^2.0'),
            Composer\AndConstraint::fromString('dev-main#abc|^1.0'),
        );
    }

    public function testWithAndConstraintsReturnsOrConstraintWithSeparatorsByPositionWhenAndConstraintsAreRemoved(): void
    {
        $orConstraint = Composer\OrConstraint::fromString('^4.0 || ^4.1|^5.0');

        $andConstraints = $orConstraint->andConstraints();

        $mutated = $orConstraint->withAndConstraints(
            $andConstraints[0],
            $andConstraints[2],
        );

        self::assertNotSame($orConstraint, $mutated);
        self::assertEquals(Composer\OrConstraint::fromString('^4.0 || ^5.0'), $mutated);
    }

    public function testWithAndConstraintsReturnsOrConstraintWithDefaultSeparatorWhenAndConstraintsAreAdded(): void
    {
        $orConstraint = Composer\OrConstraint::fromString('^4.0');

        $andConstraintOne = Composer\AndConstraint::fromString('^4.0');
        $andConstraintTwo = Composer\AndConstraint::fromString('^5.0');

        $mutated = $orConstraint->withAndConstraints(
            $andConstraintOne,
            $andConstraintTwo,
        );

        self::assertNotSame($orConstraint, $mutated);
        self::assertEquals(Composer\OrConstraint::fromString('^4.0 || ^5.0'), $mutated);
    }

    public function testWithAndConstraintsReturnsOrConstraintWithSeparatorsByPositionAndDefaultSeparatorWhenAndConstraintsAreAdded(): void
    {
        $orConstraint = Composer\OrConstraint::fromString('^1.0|^2.0');

        $andConstraintOne = Composer\AndConstraint::fromString('^1.0');
        $andConstraintTwo = Composer\AndConstraint::fromString('^2.0');
        $andConstraintThree = Composer\AndConstraint::fromString('^3.0');

        $mutated = $orConstraint->withAndConstraints(
            $andConstraintOne,
            $andConstraintTwo,
            $andConstraintThree,
        );

        self::assertNotSame($orConstraint, $mutated);
        self::assertEquals(Composer\OrConstraint::fromString('^1.0|^2.0 || ^3.0'), $mutated);
    }

    public function testWithAndConstraintsReturnsOrConstraintWithDifferentIntervalsWhenAndConstraintsCoverDifferentVersions(): void
    {
        $orConstraint = Composer\OrConstraint::fromString('^1.0 || ^2.0');

        $mutated = $orConstraint->withAndConstraints(Composer\AndConstraint::fromString('^1.0'));

        self::assertFalse($mutated->intervals()->equals($orConstraint->intervals()));
    }

    public function testWithAndConstraintsReturnsOrConstraintWithEqualIntervalsWhenAndConstraintsCoverSameVersions(): void
    {
        $orConstraint = Composer\OrConstraint::fromString('^1.0 || ^2.0');

        $mutated = $orConstraint->withAndConstraints(
            Composer\AndConstraint::fromString('^2.0'),
            Composer\AndConstraint::fromString('^1.0'),
        );

        self::assertTrue($mutated->intervals()->equals($orConstraint->intervals()));
    }

    public function testWithoutRedundantAndConstraintsThrowsInvalidAndConstraintPreferenceWhenAndConstraintPreferenceReturnsAndConstraintThatWasNotPassed(): void
    {
        $andConstraintPreference = new class() implements Composer\AndConstraintPreference {
            public function preferred(
                Composer\AndConstraint $andConstraint,
                Composer\AndConstraint ...$andConstraints
            ): Composer\AndConstraint {
                return Composer\AndConstraint::fromString($andConstraint->toString());
            }
        };

        $orConstraint = Composer\OrConstraint::fromString('>=1.0 <2.0 || ^1.0');

        $this->expectException(Composer\InvalidAndConstraintPreference::class);

        $orConstraint->withoutRedundantAndConstraints($andConstraintPreference);
    }

    public function testWithoutRedundantAndConstraintsKeepsAndConstraintThatAndConstraintPreferenceReturns(): void
    {
        $andConstraintPreference = new class() implements Composer\AndConstraintPreference {
            public function preferred(
                Composer\AndConstraint $andConstraint,
                Composer\AndConstraint ...$andConstraints
            ): Composer\AndConstraint {
                if ([] === $andConstraints) {
                    return $andConstraint;
                }

                return $andConstraints[\count($andConstraints) - 1];
            }
        };

        $orConstraint = Composer\OrConstraint::fromString('^1.0 || >=1.0 <2.0 || ^2.0 || ~1.0');

        $mutated = $orConstraint->withoutRedundantAndConstraints($andConstraintPreference);

        self::assertSame('^2.0 || ~1.0', $mutated->toString());
    }

    /**
     * @dataProvider provideValueWithoutRedundantAndConstraints
     */
    public function testWithoutRedundantAndConstraintsReturnsSameOrConstraintWhenAndConstraintsAreNotRedundant(string $value): void
    {
        $orConstraint = Composer\OrConstraint::fromString($value);

        self::assertSame($orConstraint, $orConstraint->withoutRedundantAndConstraints(new Composer\DefaultAndConstraintPreference()));
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueWithoutRedundantAndConstraints(): iterable
    {
        $values = [
            'and-constraint-with-abbreviated-alpha-version-covered-by-stable-and-constraint' => '1.0.0-a1 || ^1.0',
            'and-constraint-with-abbreviated-beta-version-covered-by-stable-and-constraint' => '1.0.0-b1 || ^1.0',
            'and-constraint-with-alpha-comparison-covered-by-stable-and-constraint' => '>=1.0.0-alpha1 <2.0 || ^1.0',
            'and-constraint-with-alpha-version-covered-by-stable-and-constraint' => '1.0.0-alpha1 || ^1.0',
            'and-constraint-with-beta-caret-covered-by-stable-and-constraint' => '^1.0-beta || ^1.0',
            'and-constraint-with-beta-version-covered-by-stable-and-constraint' => '1.0.0-beta1 || ^1.0',
            'and-constraint-with-dev-version-and-commit-reference-covered-by-stable-and-constraint' => '1.0.x-dev#abc123 || ^1.0',
            'and-constraint-with-dev-version-covered-by-stable-and-constraint' => '1.0.x-dev || ^1.0',
            'and-constraint-with-dot-dev-version-covered-by-stable-and-constraint' => '1.0.0.dev || ^1.0',
            'and-constraint-with-inline-alias-covered-by-earlier-and-constraint' => '^1.0 || 1.2.0 as 1.1.0',
            'and-constraint-with-inline-alias-of-beta-version-covered-by-stable-and-constraint' => '1.0.0-beta1 as 1.0.0 || ^1.0',
            'and-constraint-with-less-stable-stability-flag-first-covered-by-and-constraint-with-more-stable-stability-flag' => '>=1.0@dev <1.5@beta || ^1.0@beta',
            'and-constraint-with-less-stable-stability-flag-last-covered-by-and-constraint-with-more-stable-stability-flag' => '>=1.0@beta <1.5@dev || ^1.0@beta',
            'and-constraint-with-less-stable-version-first-covered-by-and-constraint-with-more-stable-version' => '>=1.0.0-alpha1 <1.5.0-beta1 || ^1.0-beta',
            'and-constraint-with-less-stable-version-last-covered-by-and-constraint-with-more-stable-version' => '>=1.0.0-beta1 <1.5.0-alpha1 || ^1.0-beta',
            'and-constraint-with-rc-version-covered-by-stable-and-constraint' => '1.0.0-RC1 || ^1.0',
            'and-constraint-with-stability-flag-covered-by-and-constraint-with-more-stable-stability-flag' => '^1.2@dev || ^1.0@beta',
            'and-constraint-with-stability-flag-covered-by-and-constraint-without-stability-flag' => '^1.2@beta || ^1.0',
            'and-constraints-covering-different-versions' => '^1.0 || ^2.0',
            'and-constraints-overlapping' => '>=1.0 <1.5 || >=1.2 <2.0',
            'one-and-constraint' => '^1.0',
            'stable-and-constraint-covering-and-constraint-with-beta-version' => '^1.0 || 1.0.0-beta1',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideValueAndExpectedValueWithoutRedundantAndConstraints
     */
    public function testWithoutRedundantAndConstraintsReturnsOrConstraintWithoutRedundantAndConstraints(
        string $value,
        string $expectedValue
    ): void {
        $orConstraint = Composer\OrConstraint::fromString($value);

        $mutated = $orConstraint->withoutRedundantAndConstraints(new Composer\DefaultAndConstraintPreference());

        self::assertNotSame($orConstraint, $mutated);
        self::assertSame($expectedValue, $mutated->toString());
    }

    /**
     * @dataProvider provideValueAndExpectedValueWithoutRedundantAndConstraints
     */
    public function testWithoutRedundantAndConstraintsReturnsOrConstraintWithEqualIntervals(string $value): void
    {
        $orConstraint = Composer\OrConstraint::fromString($value);

        $mutated = $orConstraint->withoutRedundantAndConstraints(new Composer\DefaultAndConstraintPreference());

        self::assertTrue($mutated->intervals()->equals($orConstraint->intervals()));
    }

    /**
     * @return \Generator<string, array{0: string, 1: string}>
     */
    public static function provideValueAndExpectedValueWithoutRedundantAndConstraints(): iterable
    {
        $values = [
            'and-constraint-covered-by-and-constraint-with-more-stable-stability-flag-and-by-and-constraint-with-less-stable-stability-flag' => [
                '^1.2@beta || ^1.0 || ^1.0@dev',
                '^1.0@dev',
            ],
            'and-constraint-covered-by-earlier-and-constraint' => [
                '^1.0 || ^1.2',
                '^1.0',
            ],
            'and-constraint-covered-by-later-and-constraint' => [
                '^1.2 || ^1.0',
                '^1.0',
            ],
            'and-constraint-covered-by-later-and-constraint-after-and-constraint-covering-other-versions' => [
                '^2.0 || ^1.2 || ^1.0',
                '^2.0 || ^1.0',
            ],
            'and-constraint-covered-by-stable-and-constraint-and-by-and-constraint-with-same-inferred-stability' => [
                '1.0.0-beta1 || ^1.0 || ^1.0-beta',
                '^1.0 || ^1.0-beta',
            ],
            'and-constraint-with-patch-version-covered-by-later-and-constraint' => [
                '1.0.0-p1 || ^1.0',
                '^1.0',
            ],
            'and-constraint-with-stability-flag-covered-by-and-constraint-with-less-stable-stability-flag' => [
                '^1.2@beta || ^1.0@dev',
                '^1.0@dev',
            ],
            'and-constraint-with-stable-modifier-covered-by-later-and-constraint' => [
                '1.0.0-stable || ^1.0',
                '^1.0',
            ],
            'and-constraint-with-stable-version-covered-by-and-constraint-with-dev-version' => [
                'master || dev-master',
                'dev-master',
            ],
            'and-constraint-without-stability-flag-covered-by-earlier-and-constraint-with-stability-flag' => [
                '^1.0@dev || ^1.0',
                '^1.0@dev',
            ],
            'and-constraint-without-stability-flag-covered-by-later-and-constraint-with-stability-flag' => [
                '^1.0 || ^1.0@dev',
                '^1.0@dev',
            ],
            'and-constraint-without-stability-flag-covered-by-later-and-constraint-with-stable-stability-flag' => [
                '^1.0 || ^1.0@stable',
                '^1.0@stable',
            ],
            'and-constraints-covered-in-chain' => [
                '^1.4 || ^1.2 || ^1.0',
                '^1.0',
            ],
            'and-constraints-covering-same-versions' => [
                '^1.0 || ^1.0',
                '^1.0',
            ],
            'and-constraints-covering-same-versions-with-fewer-single-version-constraints-later' => [
                '>=1.0 <2.0 || ^1.0',
                '^1.0',
            ],
            'and-constraints-covering-same-versions-with-shorter-and-constraint-later' => [
                '^1.0.0 || ^1.0',
                '^1.0',
            ],
            'and-constraints-covering-same-versions-with-simplest-and-constraint-last' => [
                '^1.0.0 || >=1.0 <2.0 || ^1.0',
                '^1.0',
            ],
            'and-constraints-covering-same-versions-written-differently' => [
                '~1.0 || ^1.0 || >=1.0 <2.0',
                '^1.0',
            ],
            'and-constraints-with-inline-alias' => [
                'dev-main as 1.0.x-dev || dev-main',
                'dev-main as 1.0.x-dev',
            ],
            'and-constraints-with-inline-alias-later' => [
                'dev-main || dev-main as 1.0.x-dev',
                'dev-main as 1.0.x-dev',
            ],
            'and-constraints-with-same-stability-flag' => [
                '^1.0@dev || ^1.0@dev',
                '^1.0@dev',
            ],
            'any-version-constraint' => [
                '^1.0 || *',
                '*',
            ],
            'branches-covering-same-versions' => [
                'dev-main || dev-main',
                'dev-main',
            ],
            'separators-as-written-when-first-and-constraint-is-redundant' => [
                '^1.2 | ^1.0 || ^2.0',
                '^1.0 || ^2.0',
            ],
            'separators-as-written-when-last-and-constraint-is-redundant' => [
                '^1.0|^2.0 || ^2.1',
                '^1.0|^2.0',
            ],
        ];

        foreach ($values as $key => [$value, $expectedValue]) {
            yield $key => [
                $value,
                $expectedValue,
            ];
        }
    }

    /**
     * @dataProvider provideSortDirectionAndValueWithSortedAndConstraints
     */
    public function testWithSortedAndConstraintsReturnsSameOrConstraintWhenAndConstraintsAreSorted(
        Composer\SortDirection $sortDirection,
        string $value
    ): void {
        $orConstraint = Composer\OrConstraint::fromString($value);

        self::assertSame($orConstraint, $orConstraint->withSortedAndConstraints($sortDirection));
    }

    /**
     * @return \Generator<string, array{0: Composer\SortDirection, 1: string}>
     */
    public static function provideSortDirectionAndValueWithSortedAndConstraints(): iterable
    {
        $values = [
            'ascending-and-constraints-covering-different-versions' => [
                Composer\SortDirection::ascending(),
                '^1.0 || ^2.0',
            ],
            'ascending-and-constraints-covering-same-versions' => [
                Composer\SortDirection::ascending(),
                '^1.0 || ^1.0.0',
            ],
            'ascending-and-constraints-with-branch' => [
                Composer\SortDirection::ascending(),
                '^1.0 || dev-main',
            ],
            'ascending-identical-and-constraints' => [
                Composer\SortDirection::ascending(),
                '^1.0 || ^1.0',
            ],
            'ascending-one-and-constraint' => [
                Composer\SortDirection::ascending(),
                '^1.0',
            ],
            'descending-and-constraints-covering-different-versions' => [
                Composer\SortDirection::descending(),
                '^2.0 || ^1.0',
            ],
            'descending-and-constraints-covering-same-versions' => [
                Composer\SortDirection::descending(),
                '^1.0.0 || ^1.0',
            ],
            'descending-and-constraints-with-branch' => [
                Composer\SortDirection::descending(),
                'dev-main || ^1.0',
            ],
            'descending-identical-and-constraints' => [
                Composer\SortDirection::descending(),
                '^1.0 || ^1.0',
            ],
            'descending-one-and-constraint' => [
                Composer\SortDirection::descending(),
                '^1.0',
            ],
        ];

        foreach ($values as $key => [$sortDirection, $value]) {
            yield $key => [
                $sortDirection,
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideSortDirectionValueAndExpectedValueWithSortedAndConstraints
     */
    public function testWithSortedAndConstraintsReturnsOrConstraintWithSortedAndConstraints(
        Composer\SortDirection $sortDirection,
        string $value,
        string $expectedValue
    ): void {
        $orConstraint = Composer\OrConstraint::fromString($value);

        $mutated = $orConstraint->withSortedAndConstraints($sortDirection);

        self::assertNotSame($orConstraint, $mutated);
        self::assertSame($expectedValue, $mutated->toString());
    }

    /**
     * @dataProvider provideSortDirectionValueAndExpectedValueWithSortedAndConstraints
     */
    public function testWithSortedAndConstraintsReturnsOrConstraintWithEqualIntervals(
        Composer\SortDirection $sortDirection,
        string $value
    ): void {
        $orConstraint = Composer\OrConstraint::fromString($value);

        $mutated = $orConstraint->withSortedAndConstraints($sortDirection);

        self::assertTrue($mutated->intervals()->equals($orConstraint->intervals()));
    }

    /**
     * @return \Generator<string, array{0: Composer\SortDirection, 1: string, 2: string}>
     */
    public static function provideSortDirectionValueAndExpectedValueWithSortedAndConstraints(): iterable
    {
        $values = [
            'ascending-and-constraints-covering-different-versions' => [
                Composer\SortDirection::ascending(),
                '^2.0 || ^1.0',
                '^1.0 || ^2.0',
            ],
            'ascending-and-constraints-covering-same-versions' => [
                Composer\SortDirection::ascending(),
                '^1.0.0 || ^1.0',
                '^1.0 || ^1.0.0',
            ],
            'ascending-and-constraints-with-branch' => [
                Composer\SortDirection::ascending(),
                'dev-main || ^1.0',
                '^1.0 || dev-main',
            ],
            'ascending-and-constraints-with-separators' => [
                Composer\SortDirection::ascending(),
                '^5.0 | dev-main || ^4.0',
                '^4.0 | ^5.0 || dev-main',
            ],
            'ascending-many-and-constraints' => [
                Composer\SortDirection::ascending(),
                'dev-main || ^5.0 || <2.0 || ^4.0 || 1.0.0-beta',
                '<2.0 || 1.0.0-beta || ^4.0 || ^5.0 || dev-main',
            ],
            'descending-and-constraints-covering-different-versions' => [
                Composer\SortDirection::descending(),
                '^1.0 || ^2.0',
                '^2.0 || ^1.0',
            ],
            'descending-and-constraints-covering-same-versions' => [
                Composer\SortDirection::descending(),
                '^1.0 || ^1.0.0',
                '^1.0.0 || ^1.0',
            ],
            'descending-and-constraints-with-branch' => [
                Composer\SortDirection::descending(),
                '^1.0 || dev-main',
                'dev-main || ^1.0',
            ],
            'descending-and-constraints-with-separators' => [
                Composer\SortDirection::descending(),
                '^4.0 | dev-main || ^5.0',
                'dev-main | ^5.0 || ^4.0',
            ],
            'descending-many-and-constraints' => [
                Composer\SortDirection::descending(),
                'dev-main || ^5.0 || <2.0 || ^4.0 || 1.0.0-beta',
                'dev-main || ^5.0 || ^4.0 || 1.0.0-beta || <2.0',
            ],
        ];

        foreach ($values as $key => [$sortDirection, $value, $expectedValue]) {
            yield $key => [
                $sortDirection,
                $value,
                $expectedValue,
            ];
        }
    }
}
