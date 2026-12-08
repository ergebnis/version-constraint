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
 * @covers \Ergebnis\VersionConstraint\Composer\LessThanOrEqualVersionRange
 *
 * @uses \Ergebnis\VersionConstraint\Composer\Comparison
 * @uses \Ergebnis\VersionConstraint\Composer\ComparisonOperator
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidLessThanOrEqualVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\Version
 */
final class LessThanOrEqualVersionRangeTest extends Framework\TestCase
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
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\LessThanVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\NotEqualVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\StabilityFlagVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\TildeVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\WildcardVersionRangeProvider::valid
     */
    public function testFromStringThrowsInvalidLessThanOrEqualVersionRangeWhenValueIsNotRecognizedByComposer(string $value): void
    {
        $this->expectException(Composer\InvalidLessThanOrEqualVersionRange::class);

        Composer\LessThanOrEqualVersionRange::fromString($value);
    }

    /**
     * @dataProvider provideValueOperatorAndVersion
     */
    public function testFromStringReturnsLessThanOrEqualVersionRangeWhenValueIsRecognizedByComposer(
        string $value,
        Composer\ComparisonOperator $operator,
        Composer\Version $version
    ): void {
        $versionConstraint = Composer\LessThanOrEqualVersionRange::fromString($value);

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
            'less-than-or-equal-major-one' => [
                '<=1',
                Composer\ComparisonOperator::fromString('<='),
                Composer\Version::fromString('1'),
            ],
            'less-than-or-equal-major-one-minor' => [
                '<=1.2',
                Composer\ComparisonOperator::fromString('<='),
                Composer\Version::fromString('1.2'),
            ],
            'less-than-or-equal-major-one-minor-patch' => [
                '<=1.2.3',
                Composer\ComparisonOperator::fromString('<='),
                Composer\Version::fromString('1.2.3'),
            ],
            'less-than-or-equal-major-one-minor-patch-extra' => [
                '<=1.2.3.4',
                Composer\ComparisonOperator::fromString('<='),
                Composer\Version::fromString('1.2.3.4'),
            ],
            'less-than-or-equal-major-zero' => [
                '<=0',
                Composer\ComparisonOperator::fromString('<='),
                Composer\Version::fromString('0'),
            ],
            'less-than-or-equal-v-major-one' => [
                '<=v1',
                Composer\ComparisonOperator::fromString('<='),
                Composer\Version::fromString('v1'),
            ],
            'less-than-or-equal-v-major-one-minor-patch' => [
                '<=v1.2.3',
                Composer\ComparisonOperator::fromString('<='),
                Composer\Version::fromString('v1.2.3'),
            ],
            'less-than-or-equal-whitespace-major-one-minor-zero' => [
                '<= 1.0',
                Composer\ComparisonOperator::fromString('<='),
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

    public function testWithVersionThrowsInvalidLessThanOrEqualVersionRangeWhenValueWithVersionIsNotRecognizedByComposer(): void
    {
        $versionConstraint = Composer\LessThanOrEqualVersionRange::fromString('<= 1.0@dev');

        $version = Composer\Version::fromString('main-dev');

        $this->expectException(Composer\InvalidLessThanOrEqualVersionRange::class);

        $versionConstraint->withVersion($version);
    }

    public function testWithVersionReturnsLessThanOrEqualVersionRangeWithVersion(): void
    {
        $versionConstraint = Composer\LessThanOrEqualVersionRange::fromString('<=v4.0');

        $version = Composer\Version::fromString('4.0');

        $mutated = $versionConstraint->withVersion($version);

        self::assertNotSame($versionConstraint, $mutated);
        self::assertEquals(Composer\LessThanOrEqualVersionRange::fromString('<=4.0'), $mutated);
    }

    public function testWithVersionReturnsLessThanOrEqualVersionRangeWithDifferentIntervalsWhenVersionIsDifferent(): void
    {
        $versionConstraint = Composer\LessThanOrEqualVersionRange::fromString('<=4.0');

        $version = Composer\Version::fromString('5.0');

        $mutated = $versionConstraint->withVersion($version);

        self::assertFalse($mutated->intervals()->equals($versionConstraint->intervals()));
    }

    public function testWithVersionReturnsLessThanOrEqualVersionRangeWithEqualIntervalsWhenVersionIsEquivalent(): void
    {
        $versionConstraint = Composer\LessThanOrEqualVersionRange::fromString('<=v4.0');

        $version = Composer\Version::fromString('4.0');

        $mutated = $versionConstraint->withVersion($version);

        self::assertTrue($mutated->intervals()->equals($versionConstraint->intervals()));
    }
}
