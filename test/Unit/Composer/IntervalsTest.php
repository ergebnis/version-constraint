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

use Composer\Semver;
use Ergebnis\VersionConstraint\Composer;
use PHPUnit\Framework;

/**
 * @covers \Ergebnis\VersionConstraint\Composer\AndConstraint::intervals
 * @covers \Ergebnis\VersionConstraint\Composer\AnyVersionConstraint::intervals
 * @covers \Ergebnis\VersionConstraint\Composer\CaretVersionRange::intervals
 * @covers \Ergebnis\VersionConstraint\Composer\CommitReferenceVersionConstraint::intervals
 * @covers \Ergebnis\VersionConstraint\Composer\ExactVersionConstraint::intervals
 * @covers \Ergebnis\VersionConstraint\Composer\GreaterThanOrEqualVersionRange::intervals
 * @covers \Ergebnis\VersionConstraint\Composer\GreaterThanVersionRange::intervals
 * @covers \Ergebnis\VersionConstraint\Composer\HyphenatedVersionRange::intervals
 * @covers \Ergebnis\VersionConstraint\Composer\InlineAliasVersionConstraint::intervals
 * @covers \Ergebnis\VersionConstraint\Composer\Intervals
 * @covers \Ergebnis\VersionConstraint\Composer\IntervalsFactory
 * @covers \Ergebnis\VersionConstraint\Composer\LessThanOrEqualVersionRange::intervals
 * @covers \Ergebnis\VersionConstraint\Composer\LessThanVersionRange::intervals
 * @covers \Ergebnis\VersionConstraint\Composer\NotEqualVersionConstraint::intervals
 * @covers \Ergebnis\VersionConstraint\Composer\OrConstraint::intervals
 * @covers \Ergebnis\VersionConstraint\Composer\StabilityFlagVersionConstraint::intervals
 * @covers \Ergebnis\VersionConstraint\Composer\TildeVersionRange::intervals
 * @covers \Ergebnis\VersionConstraint\Composer\WildcardVersionRange::intervals
 *
 * @uses \Ergebnis\VersionConstraint\Composer\AndConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\AnyVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\Bound
 * @uses \Ergebnis\VersionConstraint\Composer\BoundOperator
 * @uses \Ergebnis\VersionConstraint\Composer\Branch
 * @uses \Ergebnis\VersionConstraint\Composer\Branches
 * @uses \Ergebnis\VersionConstraint\Composer\CaretVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\CommitReferenceVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\Comparison
 * @uses \Ergebnis\VersionConstraint\Composer\ComparisonOperator
 * @uses \Ergebnis\VersionConstraint\Composer\ExactVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\GreaterThanOrEqualVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\GreaterThanVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\HyphenatedVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\InlineAliasVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\LessThanOrEqualVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\LessThanVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\NormalizedVersion
 * @uses \Ergebnis\VersionConstraint\Composer\NotEqualVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\NumericInterval
 * @uses \Ergebnis\VersionConstraint\Composer\NumericIntervals
 * @uses \Ergebnis\VersionConstraint\Composer\OrConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\Pattern
 * @uses \Ergebnis\VersionConstraint\Composer\RegularExpressionVersionConstraintParser
 * @uses \Ergebnis\VersionConstraint\Composer\SingleVersionConstraintParser
 * @uses \Ergebnis\VersionConstraint\Composer\StabilityFlagVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\TildeVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\Version
 * @uses \Ergebnis\VersionConstraint\Composer\WildcardVersionRange
 */
final class IntervalsTest extends Framework\TestCase
{
    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\AnyVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\CaretVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\CommitReferenceVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\ExactVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\GreaterThanOrEqualVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\GreaterThanVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\HyphenatedVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\InlineAliasVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\LessThanOrEqualVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\LessThanVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\NotEqualVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\StabilityFlagVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\TildeVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\WildcardVersionRangeProvider::valid
     */
    public function testIntervalsOfSingleVersionConstraintEqualIntervalsOfComposer(string $value): void
    {
        $singleVersionConstraint = Composer\SingleVersionConstraintParser::parse($value);

        self::assertSame(self::composerIntervals($value), self::intervals($singleVersionConstraint->intervals()));
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\AnyVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\CaretVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\CommitReferenceVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\ExactVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\GreaterThanOrEqualVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\GreaterThanVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\HyphenatedVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\InlineAliasVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\LessThanOrEqualVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\LessThanVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\NotEqualVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\StabilityFlagVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\TildeVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\VersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\WildcardVersionRangeProvider::valid
     * @dataProvider provideEdgeCase
     */
    public function testIntervalsOfVersionConstraintEqualIntervalsOfComposer(string $value): void
    {
        $parser = new Composer\RegularExpressionVersionConstraintParser();

        $versionConstraint = $parser->parse($value);

        self::assertSame(self::composerIntervals($value), self::intervals($versionConstraint->intervals()));
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideEdgeCase(): iterable
    {
        $values = [
            'and-branch-and-branch' => 'dev-a dev-a',
            'and-branch-and-different-branch' => 'dev-a dev-b',
            'and-branch-and-not-equal-branch' => 'dev-a !=dev-b',
            'and-branch-and-not-equal-same-branch' => 'dev-a !=dev-a',
            'and-greater-than-and-less-than-or-equal-same-version' => '>1.0 <=1.0',
            'and-greater-than-or-equal-and-less-than-or-equal-same-version' => '>=1.0 <=1.0',
            'and-greater-than-or-equal-and-less-than-same-version' => '>=1.0 <1.0',
            'and-not-equal-branch-and-branch' => '!=dev-a dev-a',
            'and-not-equal-branch-and-not-equal-branch' => '!=dev-a !=dev-b',
            'and-three-not-equal-branches' => '!=dev-a !=dev-b !=dev-c',
            'exact-stability-flag-dev' => '=1.0@dev',
            'greater-than-alpha-stability-flag-dev' => '>1.0-alpha@dev',
            'greater-than-dev-stability-flag-beta' => '>1.0-dev@beta',
            'greater-than-or-equal-branch' => '>=dev-main',
            'greater-than-or-equal-stability-flag-beta' => '>=1.0@beta',
            'greater-than-patch-stability-flag-dev' => '>1.0-patch1@dev',
            'greater-than-rc-stability-flag-dev' => '>1.0-RC1@dev',
            'greater-than-stability-flag-dev' => '>1.0@dev',
            'greater-than-stability-flag-stable' => '>1.0@stable',
            'greater-than-unstable-stability-flag-dev' => '>1.0-beta@dev',
            'hyphenated-from-branch' => '1.0.x-dev - 2.0',
            'hyphenated-from-dev' => '1.0-dev - 2.0',
            'hyphenated-to-major' => '1.0 - 2',
            'hyphenated-to-major-minor-patch' => '1.0 - 2.0.0',
            'hyphenated-to-major-minor-patch-extra' => '1.0 - 2.0.0.1',
            'less-than-stability-flag-rc' => '<2.0@RC',
            'not-equal-stability-flag-dev' => '!=1.0@dev',
            'or-branch-or-not-equal-branch' => 'dev-a || !=dev-b',
            'or-branch-or-not-equal-same-branch' => 'dev-a || !=dev-a',
            'or-not-equal-branch-or-branch' => '!=dev-a || dev-a',
            'or-not-equal-branch-or-not-equal-branch' => '!=dev-a || !=dev-b',
            'or-three-branches' => 'dev-a || dev-b || dev-c',
            'wildcard-leading-zero' => '01.*',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideSingleVersionConstraint
     */
    public function testIntervalsOfSingleVersionConstraintReturnsSameIntervalsWhenInvokedRepeatedly(Composer\SingleVersionConstraint $singleVersionConstraint): void
    {
        $intervals = $singleVersionConstraint->intervals();

        self::assertSame($intervals, $singleVersionConstraint->intervals());
    }

    /**
     * @return \Generator<string, array{0: Composer\SingleVersionConstraint}>
     */
    public static function provideSingleVersionConstraint(): iterable
    {
        $singleVersionConstraints = [
            'any-version-constraint' => Composer\AnyVersionConstraint::fromString('*'),
            'caret-version-range' => Composer\CaretVersionRange::fromString('^1.2'),
            'commit-reference-version-constraint' => Composer\CommitReferenceVersionConstraint::fromString('dev-main#abc123'),
            'exact-version-constraint' => Composer\ExactVersionConstraint::fromString('1.2.3'),
            'greater-than-or-equal-version-range' => Composer\GreaterThanOrEqualVersionRange::fromString('>=1.2'),
            'greater-than-version-range' => Composer\GreaterThanVersionRange::fromString('>1.2'),
            'hyphenated-version-range' => Composer\HyphenatedVersionRange::fromString('1.0 - 2.0'),
            'inline-alias-version-constraint' => Composer\InlineAliasVersionConstraint::fromString('dev-main as 1.0.x-dev'),
            'less-than-or-equal-version-range' => Composer\LessThanOrEqualVersionRange::fromString('<=2.0'),
            'less-than-version-range' => Composer\LessThanVersionRange::fromString('<2.0'),
            'not-equal-version-constraint' => Composer\NotEqualVersionConstraint::fromString('!=1.5'),
            'stability-flag-version-constraint' => Composer\StabilityFlagVersionConstraint::fromString('^1.0@beta'),
            'tilde-version-range' => Composer\TildeVersionRange::fromString('~1.2'),
            'wildcard-version-range' => Composer\WildcardVersionRange::fromString('1.2.*'),
        ];

        foreach ($singleVersionConstraints as $key => $singleVersionConstraint) {
            yield $key => [
                $singleVersionConstraint,
            ];
        }
    }

    public function testIntervalsOfAndConstraintReturnsSameIntervalsWhenInvokedRepeatedly(): void
    {
        $andConstraint = Composer\AndConstraint::fromString('>=1.0 <2.0');

        $intervals = $andConstraint->intervals();

        self::assertSame($intervals, $andConstraint->intervals());
    }

    public function testIntervalsOfOrConstraintReturnsSameIntervalsWhenInvokedRepeatedly(): void
    {
        $orConstraint = Composer\OrConstraint::fromString('^1.0 || ^2.0');

        $intervals = $orConstraint->intervals();

        self::assertSame($intervals, $orConstraint->intervals());
    }

    public function testCreateReturnsIntervals(): void
    {
        $numericIntervals = Composer\NumericIntervals::any();

        $branches = Composer\Branches::any();

        $intervals = Composer\Intervals::create(
            $numericIntervals,
            $branches,
        );

        self::assertSame($numericIntervals, $intervals->numericIntervals());
        self::assertSame($branches, $intervals->branches());
    }

    public function testIntervalsOfAndConstraintEqualIntervalsOfComposer(): void
    {
        $value = '>=1.0 <2.0 !=1.5';

        $andConstraint = Composer\AndConstraint::fromString($value);

        self::assertSame(self::composerIntervals($value), self::intervals($andConstraint->intervals()));
    }

    public function testIntervalsOfTildeVersionRangeEndingWithNewLineEqualIntervalsOfComposer(): void
    {
        $tildeVersionRange = Composer\TildeVersionRange::fromString("~1-beta\n");

        self::assertSame(self::composerIntervals('~1-beta'), self::intervals($tildeVersionRange->intervals()));
    }

    /**
     * @dataProvider provideCandidateAndConstraint
     */
    public function testIsSubsetOfReturnsSameResultAsComposer(
        string $candidate,
        string $constraint
    ): void {
        $parser = new Composer\RegularExpressionVersionConstraintParser();

        $versionParser = new Semver\VersionParser();

        $expected = Semver\Intervals::isSubsetOf(
            $versionParser->parseConstraints($candidate),
            $versionParser->parseConstraints($constraint),
        );

        $candidateIntervals = $parser->parse($candidate)->intervals();
        $constraintIntervals = $parser->parse($constraint)->intervals();

        self::assertSame($expected, $candidateIntervals->isSubsetOf($constraintIntervals));
    }

    /**
     * @return \Generator<string, array{0: string, 1: string}>
     */
    public static function provideCandidateAndConstraint(): iterable
    {
        $values = [
            '*',
            '1.2.3',
            '1.2.4',
            '<2.0',
            '>=2.0',
            '^1.0',
            '^1.2.5',
            '^2.0',
            '^1.0 || ^2.0',
            '~1.2.3',
            '~1.2',
            '1.2.*',
            '1.0 - 2.0',
            '!=1.5',
            '>=1.0 <1.5',
            'dev-main',
            'dev-main || ^1.0',
            '!=dev-main',
            '1.x-dev',
            '^1.0@beta',
            '1.0.0-beta',
            '>=1.0-dev',
            '>1.0-dev',
            'v*',
        ];

        foreach ($values as $candidate) {
            foreach ($values as $constraint) {
                $key = \sprintf(
                    '%s is subset of %s',
                    $candidate,
                    $constraint,
                );

                yield $key => [
                    $candidate,
                    $constraint,
                ];
            }
        }
    }

    /**
     * @dataProvider provideVersionConstraintOneAndTwoWithDifferentIntervals
     */
    public function testEqualsReturnsFalseWhenIntervalsAreDifferent(
        Composer\VersionConstraint $versionConstraintOne,
        Composer\VersionConstraint $versionConstraintTwo
    ): void {
        self::assertFalse($versionConstraintOne->intervals()->equals($versionConstraintTwo->intervals()));
    }

    /**
     * @return \Generator<string, array{0: Composer\VersionConstraint, 1: Composer\VersionConstraint}>
     */
    public static function provideVersionConstraintOneAndTwoWithDifferentIntervals(): iterable
    {
        $parser = new Composer\RegularExpressionVersionConstraintParser();

        $values = [
            'branches-exclusive-and-not-exclusive' => [
                $parser->parse('*'),
                $parser->parse('v*'),
            ],
            'different-branch-names' => [
                $parser->parse('dev-a'),
                $parser->parse('dev-b'),
            ],
            'different-end' => [
                $parser->parse('~4.1.0'),
                $parser->parse('^4.1.0'),
            ],
            'different-number-of-intervals' => [
                $parser->parse('^1.0'),
                $parser->parse('!=1.0'),
            ],
            'different-start' => [
                $parser->parse('^1.0'),
                $parser->parse('>=1.1 <2.0'),
            ],
        ];

        foreach ($values as $key => [$versionConstraintOne, $versionConstraintTwo]) {
            yield $key => [
                $versionConstraintOne,
                $versionConstraintTwo,
            ];
        }
    }

    /**
     * @dataProvider provideVersionConstraintOneAndTwoWithEqualIntervals
     */
    public function testEqualsReturnsTrueWhenIntervalsAreEqual(
        Composer\VersionConstraint $versionConstraintOne,
        Composer\VersionConstraint $versionConstraintTwo
    ): void {
        self::assertTrue($versionConstraintOne->intervals()->equals($versionConstraintTwo->intervals()));
    }

    /**
     * @return \Generator<string, array{0: Composer\VersionConstraint, 1: Composer\VersionConstraint}>
     */
    public static function provideVersionConstraintOneAndTwoWithEqualIntervals(): iterable
    {
        $parser = new Composer\RegularExpressionVersionConstraintParser();

        $values = [
            'branch-names-ascending-and-descending' => [
                $parser->parse('dev-a || dev-b'),
                $parser->parse('dev-b || dev-a'),
            ],
            'branch-names-descending-and-ascending' => [
                $parser->parse('dev-b || dev-a'),
                $parser->parse('dev-a || dev-b'),
            ],
            'tilde-and-caret' => [
                $parser->parse('~4.1'),
                $parser->parse('^4.1'),
            ],
        ];

        foreach ($values as $key => [$versionConstraintOne, $versionConstraintTwo]) {
            yield $key => [
                $versionConstraintOne,
                $versionConstraintTwo,
            ];
        }
    }

    /**
     * @dataProvider provideVersionConstraintWithSmallerIntervalsAndVersionConstraintWithGreaterIntervals
     */
    public function testCompareReturnsMinusOneWhenIntervalsAreSmaller(
        Composer\VersionConstraint $versionConstraintWithSmallerIntervals,
        Composer\VersionConstraint $versionConstraintWithGreaterIntervals
    ): void {
        self::assertSame(-1, $versionConstraintWithSmallerIntervals->intervals()->compare($versionConstraintWithGreaterIntervals->intervals()));
    }

    /**
     * @dataProvider provideVersionConstraintWithSmallerIntervalsAndVersionConstraintWithGreaterIntervals
     */
    public function testCompareReturnsOneWhenIntervalsAreGreater(
        Composer\VersionConstraint $versionConstraintWithSmallerIntervals,
        Composer\VersionConstraint $versionConstraintWithGreaterIntervals
    ): void {
        self::assertSame(1, $versionConstraintWithGreaterIntervals->intervals()->compare($versionConstraintWithSmallerIntervals->intervals()));
    }

    /**
     * @return \Generator<string, array{0: Composer\VersionConstraint, 1: Composer\VersionConstraint}>
     */
    public static function provideVersionConstraintWithSmallerIntervalsAndVersionConstraintWithGreaterIntervals(): iterable
    {
        $parser = new Composer\RegularExpressionVersionConstraintParser();

        $values = [
            'beta-before-stable' => [
                $parser->parse('1.0.0-beta'),
                $parser->parse('1.0.0'),
            ],
            'branch-names-ascending' => [
                $parser->parse('dev-a'),
                $parser->parse('dev-b'),
            ],
            'branch-names-ascending-when-written-descending' => [
                $parser->parse('dev-c || dev-a'),
                $parser->parse('dev-b || dev-c'),
            ],
            'branch-names-in-natural-order' => [
                $parser->parse('dev-feature-2'),
                $parser->parse('dev-feature-10'),
            ],
            'branches-after-numeric-intervals' => [
                $parser->parse('^1.0'),
                $parser->parse('dev-main'),
            ],
            'caret-before-caret' => [
                $parser->parse('^1.0'),
                $parser->parse('^2.0'),
            ],
            'excluded-branch-names-ascending' => [
                $parser->parse('!=dev-a'),
                $parser->parse('!=dev-b'),
            ],
            'exclusive-end-after-inclusive-end' => [
                $parser->parse('<1.0-dev'),
                $parser->parse('<=1.0-dev'),
            ],
            'exclusive-start-after-inclusive-start' => [
                $parser->parse('>=1.0-dev'),
                $parser->parse('>1.0-dev'),
            ],
            'fewer-branch-names-before-more-branch-names' => [
                $parser->parse('dev-a'),
                $parser->parse('dev-a || dev-b'),
            ],
            'fewer-intervals-before-more-intervals' => [
                $parser->parse('<1.0-stable'),
                $parser->parse('!=1.0'),
            ],
            'included-branches-before-excluded-branches' => [
                $parser->parse('v*'),
                $parser->parse('*'),
            ],
            'less-than-before-greater-than-or-equal' => [
                $parser->parse('<2.0'),
                $parser->parse('>=2.0'),
            ],
            'narrower-before-wider-with-same-start' => [
                $parser->parse('~1.2.3'),
                $parser->parse('^1.2.3'),
            ],
            'no-branches-before-branches' => [
                $parser->parse('^1.0'),
                $parser->parse('^1.0 || dev-main'),
            ],
        ];

        foreach ($values as $key => [$versionConstraintWithSmallerIntervals, $versionConstraintWithGreaterIntervals]) {
            yield $key => [
                $versionConstraintWithSmallerIntervals,
                $versionConstraintWithGreaterIntervals,
            ];
        }
    }

    /**
     * @dataProvider provideVersionConstraintOneAndTwoWithEqualIntervals
     */
    public function testCompareReturnsZeroWhenIntervalsAreEqual(
        Composer\VersionConstraint $versionConstraintOne,
        Composer\VersionConstraint $versionConstraintTwo
    ): void {
        self::assertSame(0, $versionConstraintOne->intervals()->compare($versionConstraintTwo->intervals()));
    }

    /**
     * @dataProvider provideVersionConstraintOneAndTwo
     */
    public function testCompareReturnsZeroOnlyWhenEqualsReturnsTrue(
        Composer\VersionConstraint $versionConstraintOne,
        Composer\VersionConstraint $versionConstraintTwo
    ): void {
        $intervalsOne = $versionConstraintOne->intervals();
        $intervalsTwo = $versionConstraintTwo->intervals();

        self::assertSame($intervalsOne->equals($intervalsTwo), 0 === $intervalsOne->compare($intervalsTwo));
    }

    /**
     * @dataProvider provideVersionConstraintOneAndTwo
     */
    public function testCompareIsAntisymmetric(
        Composer\VersionConstraint $versionConstraintOne,
        Composer\VersionConstraint $versionConstraintTwo
    ): void {
        $intervalsOne = $versionConstraintOne->intervals();
        $intervalsTwo = $versionConstraintTwo->intervals();

        self::assertSame($intervalsOne->compare($intervalsTwo), -$intervalsTwo->compare($intervalsOne));
    }

    /**
     * @return \Generator<string, array{0: Composer\VersionConstraint, 1: Composer\VersionConstraint}>
     */
    public static function provideVersionConstraintOneAndTwo(): iterable
    {
        $parser = new Composer\RegularExpressionVersionConstraintParser();

        $values = [
            '*',
            '!=1.5',
            '!=dev-main',
            '1.0 - 2.0',
            '1.0.0-beta',
            '1.2.*',
            '1.2.3',
            '1.x-dev',
            '<2.0',
            '>=2.0',
            '^1.0',
            '^1.0 || ^2.0',
            '^1.0 || dev-main',
            '^4.1',
            'dev-a || dev-b',
            'dev-b || dev-a',
            'dev-feature-10',
            'dev-feature-2',
            'dev-main',
            'v*',
            '~1.2.3',
            '~4.1',
        ];

        foreach ($values as $one) {
            foreach ($values as $two) {
                $key = \sprintf(
                    '%s and %s',
                    $one,
                    $two,
                );

                yield $key => [
                    $parser->parse($one),
                    $parser->parse($two),
                ];
            }
        }
    }

    /**
     * @return array{numeric: list<array{0: string, 1: string, 2: string, 3: string}>, branches: array{names: list<string>, exclude: bool}}
     */
    private static function composerIntervals(string $value): array
    {
        $versionParser = new Semver\VersionParser();

        $intervals = Semver\Intervals::get($versionParser->parseConstraints($value));

        $numeric = [];

        foreach ($intervals['numeric'] as $interval) {
            $numeric[] = [
                $interval->getStart()->getOperator(),
                $interval->getStart()->getVersion(),
                $interval->getEnd()->getOperator(),
                $interval->getEnd()->getVersion(),
            ];
        }

        $names = \array_values($intervals['branches']['names']);

        \sort($names);

        return [
            'branches' => [
                'exclude' => $intervals['branches']['exclude'],
                'names' => $names,
            ],
            'numeric' => $numeric,
        ];
    }

    /**
     * @return array{numeric: list<array{0: string, 1: string, 2: string, 3: string}>, branches: array{names: list<string>, exclude: bool}}
     */
    private static function intervals(Composer\Intervals $intervals): array
    {
        $numeric = [];

        foreach ($intervals->numericIntervals()->values() as $interval) {
            $numeric[] = [
                $interval->start()->operator()->toString(),
                $interval->start()->version()->toString(),
                $interval->end()->operator()->toString(),
                $interval->end()->version()->toString(),
            ];
        }

        $names = \array_map(static function (Composer\Branch $branch): string {
            return $branch->toString();
        }, $intervals->branches()->values());

        \sort($names);

        return [
            'branches' => [
                'exclude' => $intervals->branches()->isExclusive(),
                'names' => $names,
            ],
            'numeric' => $numeric,
        ];
    }
}
