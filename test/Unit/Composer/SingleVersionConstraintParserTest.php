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
 * @covers \Ergebnis\VersionConstraint\Composer\SingleVersionConstraintParser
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
 * @uses \Ergebnis\VersionConstraint\Composer\InlineAlias
 * @uses \Ergebnis\VersionConstraint\Composer\InlineAliasSeparator
 * @uses \Ergebnis\VersionConstraint\Composer\InlineAliasVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidSingleVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\LessThanOrEqualVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\LessThanVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\NotEqualVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\Pattern
 * @uses \Ergebnis\VersionConstraint\Composer\StabilityFlag
 * @uses \Ergebnis\VersionConstraint\Composer\StabilityFlagVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\TildeVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\Version
 * @uses \Ergebnis\VersionConstraint\Composer\WildcardVersionRange
 */
final class SingleVersionConstraintParserTest extends Framework\TestCase
{
    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\AnyVersionConstraintProvider::invalid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\CaretVersionRangeProvider::invalid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\CommitReferenceVersionConstraintProvider::invalid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\ExactVersionConstraintProvider::invalid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\HyphenatedVersionRangeProvider::invalid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\InlineAliasVersionConstraintProvider::invalid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\StabilityFlagVersionConstraintProvider::invalid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\TildeVersionRangeProvider::invalid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\WildcardVersionRangeProvider::invalid
     */
    public function testParseThrowsInvalidSingleVersionConstraintWhenValueIsNotRecognizedByComposer(string $value): void
    {
        $this->expectException(Composer\InvalidSingleVersionConstraint::class);

        Composer\SingleVersionConstraintParser::parse($value);
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\AnyVersionConstraintProvider::valid
     */
    public function testParseReturnsAnyVersionConstraintWhenValueIsAnyVersionConstraint(string $value): void
    {
        $singleVersionConstraint = Composer\SingleVersionConstraintParser::parse($value);

        self::assertInstanceOf(Composer\AnyVersionConstraint::class, $singleVersionConstraint);
        self::assertSame($value, $singleVersionConstraint->toString());
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\CaretVersionRangeProvider::valid
     */
    public function testParseReturnsCaretVersionRangeWhenValueIsCaretVersionRange(string $value): void
    {
        $singleVersionConstraint = Composer\SingleVersionConstraintParser::parse($value);

        self::assertInstanceOf(Composer\CaretVersionRange::class, $singleVersionConstraint);
        self::assertSame($value, $singleVersionConstraint->toString());
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\CommitReferenceVersionConstraintProvider::valid
     */
    public function testParseReturnsCommitReferenceVersionConstraintWhenValueIsCommitReferenceVersionConstraint(string $value): void
    {
        $singleVersionConstraint = Composer\SingleVersionConstraintParser::parse($value);

        self::assertInstanceOf(Composer\CommitReferenceVersionConstraint::class, $singleVersionConstraint);
        self::assertSame($value, $singleVersionConstraint->toString());
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\ExactVersionConstraintProvider::valid
     */
    public function testParseReturnsExactVersionConstraintWhenValueIsExactVersionConstraint(string $value): void
    {
        $singleVersionConstraint = Composer\SingleVersionConstraintParser::parse($value);

        self::assertInstanceOf(Composer\ExactVersionConstraint::class, $singleVersionConstraint);
        self::assertSame($value, $singleVersionConstraint->toString());
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\GreaterThanOrEqualVersionRangeProvider::valid
     */
    public function testParseReturnsGreaterThanOrEqualVersionRangeWhenValueIsGreaterThanOrEqualVersionRange(string $value): void
    {
        $singleVersionConstraint = Composer\SingleVersionConstraintParser::parse($value);

        self::assertInstanceOf(Composer\GreaterThanOrEqualVersionRange::class, $singleVersionConstraint);
        self::assertSame($value, $singleVersionConstraint->toString());
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\GreaterThanVersionRangeProvider::valid
     */
    public function testParseReturnsGreaterThanVersionRangeWhenValueIsGreaterThanVersionRange(string $value): void
    {
        $singleVersionConstraint = Composer\SingleVersionConstraintParser::parse($value);

        self::assertInstanceOf(Composer\GreaterThanVersionRange::class, $singleVersionConstraint);
        self::assertSame($value, $singleVersionConstraint->toString());
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\HyphenatedVersionRangeProvider::valid
     */
    public function testParseReturnsHyphenatedVersionRangeWhenValueIsHyphenatedVersionRange(string $value): void
    {
        $singleVersionConstraint = Composer\SingleVersionConstraintParser::parse($value);

        self::assertInstanceOf(Composer\HyphenatedVersionRange::class, $singleVersionConstraint);
        self::assertSame($value, $singleVersionConstraint->toString());
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\InlineAliasVersionConstraintProvider::valid
     */
    public function testParseReturnsInlineAliasVersionConstraintWhenValueIsInlineAliasVersionConstraint(string $value): void
    {
        $singleVersionConstraint = Composer\SingleVersionConstraintParser::parse($value);

        self::assertInstanceOf(Composer\InlineAliasVersionConstraint::class, $singleVersionConstraint);
        self::assertSame($value, $singleVersionConstraint->toString());
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\LessThanOrEqualVersionRangeProvider::valid
     */
    public function testParseReturnsLessThanOrEqualVersionRangeWhenValueIsLessThanOrEqualVersionRange(string $value): void
    {
        $singleVersionConstraint = Composer\SingleVersionConstraintParser::parse($value);

        self::assertInstanceOf(Composer\LessThanOrEqualVersionRange::class, $singleVersionConstraint);
        self::assertSame($value, $singleVersionConstraint->toString());
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\LessThanVersionRangeProvider::valid
     */
    public function testParseReturnsLessThanVersionRangeWhenValueIsLessThanVersionRange(string $value): void
    {
        $singleVersionConstraint = Composer\SingleVersionConstraintParser::parse($value);

        self::assertInstanceOf(Composer\LessThanVersionRange::class, $singleVersionConstraint);
        self::assertSame($value, $singleVersionConstraint->toString());
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\NotEqualVersionConstraintProvider::valid
     */
    public function testParseReturnsNotEqualVersionConstraintWhenValueIsNotEqualVersionConstraint(string $value): void
    {
        $singleVersionConstraint = Composer\SingleVersionConstraintParser::parse($value);

        self::assertInstanceOf(Composer\NotEqualVersionConstraint::class, $singleVersionConstraint);
        self::assertSame($value, $singleVersionConstraint->toString());
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\StabilityFlagVersionConstraintProvider::valid
     */
    public function testParseReturnsStabilityFlagVersionConstraintWhenValueIsStabilityFlagVersionConstraint(string $value): void
    {
        $singleVersionConstraint = Composer\SingleVersionConstraintParser::parse($value);

        self::assertInstanceOf(Composer\StabilityFlagVersionConstraint::class, $singleVersionConstraint);
        self::assertSame($value, $singleVersionConstraint->toString());
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\TildeVersionRangeProvider::valid
     */
    public function testParseReturnsTildeVersionRangeWhenValueIsTildeVersionRange(string $value): void
    {
        $singleVersionConstraint = Composer\SingleVersionConstraintParser::parse($value);

        self::assertInstanceOf(Composer\TildeVersionRange::class, $singleVersionConstraint);
        self::assertSame($value, $singleVersionConstraint->toString());
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\WildcardVersionRangeProvider::valid
     */
    public function testParseReturnsWildcardVersionRangeWhenValueIsWildcardVersionRange(string $value): void
    {
        $singleVersionConstraint = Composer\SingleVersionConstraintParser::parse($value);

        self::assertInstanceOf(Composer\WildcardVersionRange::class, $singleVersionConstraint);
        self::assertSame($value, $singleVersionConstraint->toString());
    }
}
