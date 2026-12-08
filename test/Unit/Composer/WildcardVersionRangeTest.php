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
 * @covers \Ergebnis\VersionConstraint\Composer\WildcardVersionRange
 *
 * @uses \Ergebnis\VersionConstraint\Composer\Bound
 * @uses \Ergebnis\VersionConstraint\Composer\BoundOperator
 * @uses \Ergebnis\VersionConstraint\Composer\Branch
 * @uses \Ergebnis\VersionConstraint\Composer\Branches
 * @uses \Ergebnis\VersionConstraint\Composer\Intervals
 * @uses \Ergebnis\VersionConstraint\Composer\IntervalsFactory
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidWildcardVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\NumericInterval
 * @uses \Ergebnis\VersionConstraint\Composer\NumericIntervals
 * @uses \Ergebnis\VersionConstraint\Composer\Pattern
 * @uses \Ergebnis\VersionConstraint\Composer\TildeVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\Version
 */
final class WildcardVersionRangeTest extends Framework\TestCase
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
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\WildcardVersionRangeProvider::invalid
     */
    public function testFromStringThrowsInvalidWildcardVersionRangeWhenValueIsNotRecognizedByComposer(string $value): void
    {
        $this->expectException(Composer\InvalidWildcardVersionRange::class);

        Composer\WildcardVersionRange::fromString($value);
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\WildcardVersionRangeProvider::valid
     */
    public function testFromStringReturnsWildcardVersionRangeWhenValueIsRecognizedByComposer(string $value): void
    {
        $versionConstraint = Composer\WildcardVersionRange::fromString($value);

        self::assertSame($value, $versionConstraint->toString());

        $expectedVersion = Composer\Version::fromString((string) \preg_replace(
            '{(\.[xX*])++$}',
            '',
            $value,
        ));

        self::assertEquals($expectedVersion, $versionConstraint->version());
    }

    public function testWithVersionThrowsInvalidWildcardVersionRangeWhenValueWithVersionIsNotRecognizedByComposer(): void
    {
        $versionConstraint = Composer\WildcardVersionRange::fromString('1.0.*');

        $version = Composer\Version::fromString('dev-main');

        $this->expectException(Composer\InvalidWildcardVersionRange::class);

        $versionConstraint->withVersion($version);
    }

    public function testWithVersionReturnsWildcardVersionRangeWithVersion(): void
    {
        $versionConstraint = Composer\WildcardVersionRange::fromString('v4.1.*');

        $version = Composer\Version::fromString('4.1');

        $mutated = $versionConstraint->withVersion($version);

        self::assertNotSame($versionConstraint, $mutated);
        self::assertEquals(Composer\WildcardVersionRange::fromString('4.1.*'), $mutated);
    }

    public function testWithVersionReturnsWildcardVersionRangeWithDifferentIntervalsWhenVersionIsDifferent(): void
    {
        $versionConstraint = Composer\WildcardVersionRange::fromString('4.1.*');

        $version = Composer\Version::fromString('5.1');

        $mutated = $versionConstraint->withVersion($version);

        self::assertFalse($mutated->intervals()->equals($versionConstraint->intervals()));
    }

    public function testWithVersionReturnsWildcardVersionRangeWithEqualIntervalsWhenVersionIsEquivalent(): void
    {
        $versionConstraint = Composer\WildcardVersionRange::fromString('v4.1.*');

        $version = Composer\Version::fromString('4.1');

        $mutated = $versionConstraint->withVersion($version);

        self::assertTrue($mutated->intervals()->equals($versionConstraint->intervals()));
    }

    public function testWithAsterisksReturnsWildcardVersionRangeWithAsterisks(): void
    {
        $versionConstraint = Composer\WildcardVersionRange::fromString('4.x.X');

        $mutated = $versionConstraint->withAsterisks();

        self::assertNotSame($versionConstraint, $mutated);
        self::assertEquals(Composer\WildcardVersionRange::fromString('4.*.*'), $mutated);
    }

    public function testWithAsterisksReturnsWildcardVersionRangeWithEqualIntervals(): void
    {
        $versionConstraint = Composer\WildcardVersionRange::fromString('4.x.X');

        $mutated = $versionConstraint->withAsterisks();

        self::assertTrue($mutated->intervals()->equals($versionConstraint->intervals()));
    }

    /**
     * @dataProvider provideWildcardVersionRangeAndTildeVersionRange
     */
    public function testToTildeVersionRangeReturnsTildeVersionRangeWithEqualIntervals(
        string $value,
        string $expectedValue
    ): void {
        $wildcardVersionRange = Composer\WildcardVersionRange::fromString($value);

        $tildeVersionRange = $wildcardVersionRange->toTildeVersionRange();

        self::assertSame($expectedValue, $tildeVersionRange->toString());
        self::assertTrue($tildeVersionRange->intervals()->equals($wildcardVersionRange->intervals()));
    }

    /**
     * @return \Generator<string, array{0: string, 1: string}>
     */
    public static function provideWildcardVersionRangeAndTildeVersionRange(): iterable
    {
        $values = [
            'major-minor-asterisk' => [
                '4.1.*',
                '~4.1.0',
            ],
            'major-minor-patch-asterisk' => [
                '1.2.3.*',
                '~1.2.3.0',
            ],
            'major-x-x' => [
                '4.x.x',
                '~4.0',
            ],
        ];

        foreach ($values as $key => [$wildcardVersionRange, $tildeVersionRange]) {
            yield $key => [
                $wildcardVersionRange,
                $tildeVersionRange,
            ];
        }
    }
}
