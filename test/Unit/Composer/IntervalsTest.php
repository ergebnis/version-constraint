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
 * @covers \Ergebnis\VersionConstraint\Composer\VersionConstraint::intervals
 * @covers \Ergebnis\VersionConstraint\Composer\WildcardVersionRange::intervals
 *
 * @uses \Ergebnis\VersionConstraint\Composer\AndConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\AnyVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\Bound
 * @uses \Ergebnis\VersionConstraint\Composer\Branches
 * @uses \Ergebnis\VersionConstraint\Composer\CaretVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\CommitReferenceVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\Comparison
 * @uses \Ergebnis\VersionConstraint\Composer\ExactVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\GreaterThanOrEqualVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\GreaterThanVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\HyphenatedVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\InlineAliasVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\Interval
 * @uses \Ergebnis\VersionConstraint\Composer\LessThanOrEqualVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\LessThanVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\NormalizedVersion
 * @uses \Ergebnis\VersionConstraint\Composer\NotEqualVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\OrConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\Pattern
 * @uses \Ergebnis\VersionConstraint\Composer\SingleVersionConstraintParser
 * @uses \Ergebnis\VersionConstraint\Composer\StabilityFlagVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\TildeVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\Version
 * @uses \Ergebnis\VersionConstraint\Composer\VersionConstraint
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
        $versionConstraint = Composer\VersionConstraint::fromString($value);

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

    public function testCreateReturnsIntervals(): void
    {
        $numeric = [
            Composer\Interval::any(),
        ];

        $branches = Composer\Branches::any();

        $intervals = Composer\Intervals::create(
            $numeric,
            $branches,
        );

        self::assertSame($numeric, $intervals->numeric());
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
        $versionParser = new Semver\VersionParser();

        $expected = Semver\Intervals::isSubsetOf(
            $versionParser->parseConstraints($candidate),
            $versionParser->parseConstraints($constraint),
        );

        $candidateIntervals = Composer\VersionConstraint::fromString($candidate)->intervals();
        $constraintIntervals = Composer\VersionConstraint::fromString($constraint)->intervals();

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
     * @dataProvider provideDifferentOneAndTwo
     */
    public function testEqualsReturnsFalseWhenIntervalsAreDifferent(
        string $one,
        string $two
    ): void {
        $intervalsOne = Composer\VersionConstraint::fromString($one)->intervals();
        $intervalsTwo = Composer\VersionConstraint::fromString($two)->intervals();

        self::assertFalse($intervalsOne->equals($intervalsTwo));
    }

    /**
     * @return \Generator<string, array{0: string, 1: string}>
     */
    public static function provideDifferentOneAndTwo(): iterable
    {
        $values = [
            'branches-exclusive-and-not-exclusive' => [
                '*',
                'v*',
            ],
            'different-branch-names' => [
                'dev-a',
                'dev-b',
            ],
            'different-end' => [
                '~4.1.0',
                '^4.1.0',
            ],
            'different-number-of-intervals' => [
                '^1.0',
                '!=1.0',
            ],
            'different-start' => [
                '^1.0',
                '>=1.1 <2.0',
            ],
        ];

        foreach ($values as $key => [$one, $two]) {
            yield $key => [
                $one,
                $two,
            ];
        }
    }

    public function testEqualsReturnsTrueWhenIntervalsAreEqual(): void
    {
        $one = Composer\VersionConstraint::fromString('~4.1')->intervals();
        $two = Composer\VersionConstraint::fromString('^4.1')->intervals();

        self::assertTrue($one->equals($two));
    }

    /**
     * @dataProvider provideOneAndTwoWithBranchNamesInDifferentOrder
     */
    public function testEqualsReturnsTrueWhenBranchNamesAreInDifferentOrder(
        string $one,
        string $two
    ): void {
        $intervalsOne = Composer\VersionConstraint::fromString($one)->intervals();
        $intervalsTwo = Composer\VersionConstraint::fromString($two)->intervals();

        self::assertTrue($intervalsOne->equals($intervalsTwo));
    }

    /**
     * @return \Generator<string, array{0: string, 1: string}>
     */
    public static function provideOneAndTwoWithBranchNamesInDifferentOrder(): iterable
    {
        $values = [
            'ascending-and-descending' => [
                'dev-a || dev-b',
                'dev-b || dev-a',
            ],
            'descending-and-ascending' => [
                'dev-b || dev-a',
                'dev-a || dev-b',
            ],
        ];

        foreach ($values as $key => [$one, $two]) {
            yield $key => [
                $one,
                $two,
            ];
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

        foreach ($intervals->numeric() as $interval) {
            $numeric[] = [
                $interval->start()->operator(),
                $interval->start()->version()->toString(),
                $interval->end()->operator(),
                $interval->end()->version()->toString(),
            ];
        }

        $names = $intervals->branches()->names();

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
