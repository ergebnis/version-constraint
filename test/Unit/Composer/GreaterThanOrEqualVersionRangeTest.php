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
 * @covers \Ergebnis\VersionConstraint\Composer\GreaterThanOrEqualVersionRange
 *
 * @uses \Ergebnis\VersionConstraint\Composer\Comparison
 * @uses \Ergebnis\VersionConstraint\Composer\ComparisonOperator
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidGreaterThanOrEqualVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\Version
 */
final class GreaterThanOrEqualVersionRangeTest extends Framework\TestCase
{
    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\AnyVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\CaretVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\CommitReferenceVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\ExactVersionConstraintProvider::valid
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
    public function testFromStringThrowsInvalidGreaterThanOrEqualVersionRangeWhenValueIsNotRecognizedByComposer(string $value): void
    {
        $this->expectException(Composer\InvalidGreaterThanOrEqualVersionRange::class);

        Composer\GreaterThanOrEqualVersionRange::fromString($value);
    }

    /**
     * @dataProvider provideValueOperatorAndVersion
     */
    public function testFromStringReturnsGreaterThanOrEqualVersionRangeWhenValueIsRecognizedByComposer(
        string $value,
        Composer\ComparisonOperator $operator,
        Composer\Version $version
    ): void {
        $versionConstraint = Composer\GreaterThanOrEqualVersionRange::fromString($value);

        self::assertSame($value, $versionConstraint->toString());
        self::assertEquals($operator, $versionConstraint->operator());
        self::assertEquals($version, $versionConstraint->version());
    }

    /**
     * @return \Generator<string, array{0: string, 1: Composer\ComparisonOperator, 2: Composer\Version}>
     */
    public static function provideValueOperatorAndVersion(): iterable
    {
        $values = [
            'greater-than-or-equal-branch-dev-main' => [
                '>=dev-main',
                Composer\ComparisonOperator::fromString('>='),
                Composer\Version::fromString('dev-main'),
            ],
            'greater-than-or-equal-major-one' => [
                '>=1',
                Composer\ComparisonOperator::fromString('>='),
                Composer\Version::fromString('1'),
            ],
            'greater-than-or-equal-major-one-minor' => [
                '>=1.2',
                Composer\ComparisonOperator::fromString('>='),
                Composer\Version::fromString('1.2'),
            ],
            'greater-than-or-equal-major-one-minor-patch' => [
                '>=1.2.3',
                Composer\ComparisonOperator::fromString('>='),
                Composer\Version::fromString('1.2.3'),
            ],
            'greater-than-or-equal-major-one-minor-patch-extra' => [
                '>=1.2.3.4',
                Composer\ComparisonOperator::fromString('>='),
                Composer\Version::fromString('1.2.3.4'),
            ],
            'greater-than-or-equal-major-one-whitespace-dev' => [
                '>=1 -dev',
                Composer\ComparisonOperator::fromString('>='),
                Composer\Version::fromString('1 -dev'),
            ],
            'greater-than-or-equal-major-zero' => [
                '>=0',
                Composer\ComparisonOperator::fromString('>='),
                Composer\Version::fromString('0'),
            ],
            'greater-than-or-equal-v-major-one' => [
                '>=v1',
                Composer\ComparisonOperator::fromString('>='),
                Composer\Version::fromString('v1'),
            ],
            'greater-than-or-equal-v-major-one-minor-patch' => [
                '>=v1.2.3',
                Composer\ComparisonOperator::fromString('>='),
                Composer\Version::fromString('v1.2.3'),
            ],
            'greater-than-or-equal-whitespace-major-one-minor-zero' => [
                '>= 1.0',
                Composer\ComparisonOperator::fromString('>='),
                Composer\Version::fromString('1.0'),
            ],
            'greater-than-or-equal-whitespace-major-one-minor-zero-as-major-one-minor-zero' => [
                '>= 1.0 as 1.0',
                Composer\ComparisonOperator::fromString('>='),
                Composer\Version::fromString('1.0'),
            ],
            'greater-than-or-equal-whitespace-major-one-minor-zero-stability-flag-dev' => [
                '>= 1.0@dev',
                Composer\ComparisonOperator::fromString('>='),
                Composer\Version::fromString('1.0'),
            ],
        ];

        foreach ($values as $key => [$value, $operator, $version]) {
            yield $key => [
                $value,
                $operator,
                $version,
            ];
        }
    }

    public function testWithVersionThrowsInvalidGreaterThanOrEqualVersionRangeWhenValueWithVersionIsNotRecognizedByComposer(): void
    {
        $versionConstraint = Composer\GreaterThanOrEqualVersionRange::fromString('>= 1.0@dev');

        $version = Composer\Version::fromString('main-dev');

        $this->expectException(Composer\InvalidGreaterThanOrEqualVersionRange::class);

        $versionConstraint->withVersion($version);
    }

    public function testWithVersionReturnsGreaterThanOrEqualVersionRangeWithVersion(): void
    {
        $versionConstraint = Composer\GreaterThanOrEqualVersionRange::fromString('>= v4.0 as 4.0');

        $version = Composer\Version::fromString('4.0');

        $mutated = $versionConstraint->withVersion($version);

        self::assertNotSame($versionConstraint, $mutated);
        self::assertEquals(Composer\GreaterThanOrEqualVersionRange::fromString('>= 4.0 as 4.0'), $mutated);
    }

    public function testWithVersionReturnsGreaterThanOrEqualVersionRangeWithDifferentIntervalsWhenVersionIsDifferent(): void
    {
        $versionConstraint = Composer\GreaterThanOrEqualVersionRange::fromString('>=4.0');

        $version = Composer\Version::fromString('5.0');

        $mutated = $versionConstraint->withVersion($version);

        self::assertFalse($mutated->intervals()->equals($versionConstraint->intervals()));
    }

    public function testWithVersionReturnsGreaterThanOrEqualVersionRangeWithEqualIntervalsWhenVersionIsEquivalent(): void
    {
        $versionConstraint = Composer\GreaterThanOrEqualVersionRange::fromString('>=v4.0');

        $version = Composer\Version::fromString('4.0');

        $mutated = $versionConstraint->withVersion($version);

        self::assertTrue($mutated->intervals()->equals($versionConstraint->intervals()));
    }
}
