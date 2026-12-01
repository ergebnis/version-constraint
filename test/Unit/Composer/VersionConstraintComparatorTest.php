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
 * @covers \Ergebnis\VersionConstraint\Composer\VersionConstraintComparator
 *
 * @uses \Ergebnis\VersionConstraint\Composer\AndConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\AndSeparator
 * @uses \Ergebnis\VersionConstraint\Composer\AnyVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\Bound
 * @uses \Ergebnis\VersionConstraint\Composer\BoundOperator
 * @uses \Ergebnis\VersionConstraint\Composer\Branch
 * @uses \Ergebnis\VersionConstraint\Composer\Branches
 * @uses \Ergebnis\VersionConstraint\Composer\CaretVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\Comparison
 * @uses \Ergebnis\VersionConstraint\Composer\ComparisonOperator
 * @uses \Ergebnis\VersionConstraint\Composer\ExactVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\GreaterThanOrEqualVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\HyphenatedVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\HyphenatedVersionRangeSeparator
 * @uses \Ergebnis\VersionConstraint\Composer\Intervals
 * @uses \Ergebnis\VersionConstraint\Composer\IntervalsFactory
 * @uses \Ergebnis\VersionConstraint\Composer\LessThanVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\NotEqualVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\NumericInterval
 * @uses \Ergebnis\VersionConstraint\Composer\NumericIntervals
 * @uses \Ergebnis\VersionConstraint\Composer\OrConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\OrSeparator
 * @uses \Ergebnis\VersionConstraint\Composer\Pattern
 * @uses \Ergebnis\VersionConstraint\Composer\SingleVersionConstraintParser
 * @uses \Ergebnis\VersionConstraint\Composer\StabilityFlag
 * @uses \Ergebnis\VersionConstraint\Composer\StabilityFlagVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\TildeVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\Version
 * @uses \Ergebnis\VersionConstraint\Composer\VersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\Whitespace
 * @uses \Ergebnis\VersionConstraint\Composer\WildcardVersionRange
 */
final class VersionConstraintComparatorTest extends Framework\TestCase
{
    /**
     * @dataProvider provideSmallerAndGreater
     */
    public function testCompareReturnsMinusOneWhenFirstIsSmallerThanSecond(
        string $smaller,
        string $greater
    ): void {
        $comparator = new Composer\VersionConstraintComparator();

        $result = $comparator->compare(
            Composer\VersionConstraint::fromString($smaller),
            Composer\VersionConstraint::fromString($greater),
        );

        self::assertSame(-1, $result);
    }

    /**
     * @dataProvider provideSmallerAndGreater
     */
    public function testCompareReturnsOneWhenFirstIsGreaterThanSecond(
        string $smaller,
        string $greater
    ): void {
        $comparator = new Composer\VersionConstraintComparator();

        $result = $comparator->compare(
            Composer\VersionConstraint::fromString($greater),
            Composer\VersionConstraint::fromString($smaller),
        );

        self::assertSame(1, $result);
    }

    /**
     * @return \Generator<string, array{0: string, 1: string}>
     */
    public static function provideSmallerAndGreater(): iterable
    {
        $values = [
            'beta-before-stable' => [
                '1.0.0-beta',
                '1.0.0',
            ],
            'branch-after-numeric' => [
                '^1.0',
                'dev-main',
            ],
            'caret-before-caret' => [
                '^1.0',
                '^2.0',
            ],
            'exclusive-end-after-inclusive-end' => [
                '<1.0-dev',
                '<=1.0-dev',
            ],
            'exclusive-start-after-inclusive-start' => [
                '>=1.0-dev',
                '>1.0-dev',
            ],
            'fewer-intervals-before-more-intervals' => [
                '<1.0-stable',
                '!=1.0',
            ],
            'less-than-before-greater-than-or-equal' => [
                '<2.0',
                '>=2.0',
            ],
            'narrower-before-wider-with-same-start' => [
                '~1.2.3',
                '^1.2.3',
            ],
            'same-intervals-ordered-by-string' => [
                '^1.0',
                '^1.0.0',
            ],
        ];

        foreach ($values as $key => [$smaller, $greater]) {
            yield $key => [
                $smaller,
                $greater,
            ];
        }
    }

    /**
     * @dataProvider provideOneAndTwo
     */
    public function testCompareIsAntisymmetric(
        string $one,
        string $two
    ): void {
        $comparator = new Composer\VersionConstraintComparator();

        $versionConstraintOne = Composer\VersionConstraint::fromString($one);
        $versionConstraintTwo = Composer\VersionConstraint::fromString($two);

        $resultOne = $comparator->compare(
            $versionConstraintOne,
            $versionConstraintTwo,
        );

        $resultTwo = $comparator->compare(
            $versionConstraintTwo,
            $versionConstraintOne,
        );

        self::assertSame($resultOne <=> 0, -($resultTwo <=> 0));
    }

    /**
     * @return \Generator<string, array{0: string, 1: string}>
     */
    public static function provideOneAndTwo(): iterable
    {
        $values = [
            '*',
            '1.2.3',
            '<2.0',
            '>=2.0',
            '^1.0',
            '^1.0 || ^2.0',
            '~1.2.3',
            '1.2.*',
            '1.0 - 2.0',
            '!=1.5',
            'dev-main',
            '!=dev-main',
            '1.x-dev',
            '1.0.0-beta',
        ];

        foreach ($values as $one) {
            foreach ($values as $two) {
                $key = \sprintf(
                    '%s and %s',
                    $one,
                    $two,
                );

                yield $key => [
                    $one,
                    $two,
                ];
            }
        }
    }

    public function testCompareReturnsZeroWhenValuesAreEqual(): void
    {
        $comparator = new Composer\VersionConstraintComparator();

        $result = $comparator->compare(
            Composer\VersionConstraint::fromString('^1.0'),
            Composer\VersionConstraint::fromString('^1.0'),
        );

        self::assertSame(0, $result);
    }

    public function testCompareSortsAndConstraintsOfOrConstraint(): void
    {
        $comparator = new Composer\VersionConstraintComparator();

        $andConstraints = Composer\VersionConstraint::fromString('dev-main || ^5.0 || <2.0 || ^4.0 || 1.0.0-beta')->orConstraint()->andConstraints();

        \usort($andConstraints, [
            $comparator,
            'compare',
        ]);

        $sorted = \array_map(static function (Composer\AndConstraint $andConstraint): string {
            return $andConstraint->toString();
        }, $andConstraints);

        $expected = [
            '<2.0',
            '1.0.0-beta',
            '^4.0',
            '^5.0',
            'dev-main',
        ];

        self::assertSame($expected, $sorted);
    }
}
