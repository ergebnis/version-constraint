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
 * @covers \Ergebnis\VersionConstraint\Composer\HyphenatedVersionRange
 *
 * @uses \Ergebnis\VersionConstraint\Composer\AnyVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\CaretVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\CommitReference
 * @uses \Ergebnis\VersionConstraint\Composer\CommitReferenceVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\Comparison
 * @uses \Ergebnis\VersionConstraint\Composer\ComparisonOperator
 * @uses \Ergebnis\VersionConstraint\Composer\ExactVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\GreaterThanOrEqualVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\GreaterThanVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\HyphenatedVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\HyphenatedVersionRangeSeparator
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidHyphenatedVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\LessThanOrEqualVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\LessThanVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\NotEqualVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\NumericVersion
 * @uses \Ergebnis\VersionConstraint\Composer\SingleVersionConstraintParser
 * @uses \Ergebnis\VersionConstraint\Composer\StabilityFlag
 * @uses \Ergebnis\VersionConstraint\Composer\StabilityFlagVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\TildeVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\Version
 * @uses \Ergebnis\VersionConstraint\Composer\WildcardVersionRange
 */
final class HyphenatedVersionRangeTest extends Framework\TestCase
{
    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\AnyVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\CaretVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\CommitReferenceVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\ExactVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\GreaterThanOrEqualVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\GreaterThanVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\HyphenatedVersionRangeProvider::invalid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\InlineAliasVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\LessThanOrEqualVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\LessThanVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\NotEqualVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\StabilityFlagVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\TildeVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\WildcardVersionRangeProvider::valid
     */
    public function testFromStringThrowsInvalidHyphenatedVersionRangeWhenValueIsNotRecognizedByComposer(string $value): void
    {
        $this->expectException(Composer\InvalidHyphenatedVersionRange::class);

        Composer\HyphenatedVersionRange::fromString($value);
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\HyphenatedVersionRangeProvider::valid
     */
    public function testFromStringReturnsHyphenatedVersionRangeWhenValueIsRecognizedByComposer(string $value): void
    {
        $versionConstraint = Composer\HyphenatedVersionRange::fromString($value);

        $result = \preg_match(
            '{^(?P<from>\S+)(?P<separator> +- +)(?P<to>\S+)$}',
            $value,
            $matches,
        );

        self::assertSame(1, $result);
        self::assertSame($value, $versionConstraint->toString());
        self::assertSame($matches['from'], $versionConstraint->from()->toString());
        self::assertEquals(Composer\HyphenatedVersionRangeSeparator::fromString($matches['separator']), $versionConstraint->separator());
        self::assertSame($matches['to'], $versionConstraint->to()->toString());
    }

    public function testWithFromReturnsHyphenatedVersionRangeWithFrom(): void
    {
        $versionConstraint = Composer\HyphenatedVersionRange::fromString('v1.0 - v2.0');

        $numericVersion = Composer\NumericVersion::fromString('1.0');

        $mutated = $versionConstraint->withFrom($numericVersion);

        self::assertNotSame($versionConstraint, $mutated);
        self::assertEquals(Composer\HyphenatedVersionRange::fromString('1.0 - v2.0'), $mutated);
    }

    public function testWithToReturnsHyphenatedVersionRangeWithTo(): void
    {
        $versionConstraint = Composer\HyphenatedVersionRange::fromString('v1.0 - v2.0');

        $numericVersion = Composer\NumericVersion::fromString('2.0');

        $mutated = $versionConstraint->withTo($numericVersion);

        self::assertNotSame($versionConstraint, $mutated);
        self::assertEquals(Composer\HyphenatedVersionRange::fromString('v1.0 - 2.0'), $mutated);
    }

    public function testWithFromReturnsHyphenatedVersionRangeWithTrailingNewLine(): void
    {
        $versionConstraint = Composer\HyphenatedVersionRange::fromString("v1.0 - 2.0\n");

        $numericVersion = Composer\NumericVersion::fromString('1.0');

        $mutated = $versionConstraint->withFrom($numericVersion);

        self::assertNotSame($versionConstraint, $mutated);
        self::assertEquals(Composer\HyphenatedVersionRange::fromString("1.0 - 2.0\n"), $mutated);
    }

    public function testWithFromReturnsHyphenatedVersionRangeWithDifferentIntervalsWhenNumericVersionIsDifferent(): void
    {
        $versionConstraint = Composer\HyphenatedVersionRange::fromString('1.0 - 2.0');

        $numericVersion = Composer\NumericVersion::fromString('1.5');

        $mutated = $versionConstraint->withFrom($numericVersion);

        self::assertFalse($mutated->intervals()->equals($versionConstraint->intervals()));
    }

    public function testWithFromReturnsHyphenatedVersionRangeWithEqualIntervalsWhenNumericVersionIsEquivalent(): void
    {
        $versionConstraint = Composer\HyphenatedVersionRange::fromString('v1.0 - 2.0');

        $numericVersion = Composer\NumericVersion::fromString('1.0');

        $mutated = $versionConstraint->withFrom($numericVersion);

        self::assertTrue($mutated->intervals()->equals($versionConstraint->intervals()));
    }

    public function testWithToReturnsHyphenatedVersionRangeWithTrailingNewLine(): void
    {
        $versionConstraint = Composer\HyphenatedVersionRange::fromString("1.0 - v2.0.0\n");

        $numericVersion = Composer\NumericVersion::fromString('2.0');

        $mutated = $versionConstraint->withTo($numericVersion);

        self::assertNotSame($versionConstraint, $mutated);
        self::assertEquals(Composer\HyphenatedVersionRange::fromString("1.0 - 2.0\n"), $mutated);
    }

    public function testWithToReturnsHyphenatedVersionRangeWithDifferentIntervalsWhenNumericVersionIsDifferent(): void
    {
        $versionConstraint = Composer\HyphenatedVersionRange::fromString('1.0 - 2.0');

        $numericVersion = Composer\NumericVersion::fromString('2.5');

        $mutated = $versionConstraint->withTo($numericVersion);

        self::assertFalse($mutated->intervals()->equals($versionConstraint->intervals()));
    }

    public function testWithToReturnsHyphenatedVersionRangeWithEqualIntervalsWhenNumericVersionIsEquivalent(): void
    {
        $versionConstraint = Composer\HyphenatedVersionRange::fromString('1.0 - v2.0');

        $numericVersion = Composer\NumericVersion::fromString('2.0');

        $mutated = $versionConstraint->withTo($numericVersion);

        self::assertTrue($mutated->intervals()->equals($versionConstraint->intervals()));
    }
}
