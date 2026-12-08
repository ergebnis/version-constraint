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
 * @covers \Ergebnis\VersionConstraint\Composer\RegularExpressionVersionConstraintParser
 *
 * @uses \Ergebnis\VersionConstraint\Composer\AndConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\AndSeparator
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
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidAndConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidOrConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\LessThanOrEqualVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\LessThanVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\NotEqualVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\OrConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\OrSeparator
 * @uses \Ergebnis\VersionConstraint\Composer\SingleVersionConstraintParser
 * @uses \Ergebnis\VersionConstraint\Composer\StabilityFlag
 * @uses \Ergebnis\VersionConstraint\Composer\StabilityFlagVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\TildeVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\Version
 * @uses \Ergebnis\VersionConstraint\Composer\WildcardVersionRange
 */
final class RegularExpressionVersionConstraintParserTest extends Framework\TestCase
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
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\VersionConstraintProvider::invalid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\WildcardVersionRangeProvider::invalid
     */
    public function testParseThrowsInvalidVersionConstraintWhenValueIsNotRecognizedByComposer(string $value): void
    {
        $parser = new Composer\RegularExpressionVersionConstraintParser();

        $this->expectException(Composer\InvalidVersionConstraint::class);

        $parser->parse($value);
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
     */
    public function testParseReturnsVersionConstraintWhenValueIsRecognizedByComposer(string $value): void
    {
        $parser = new Composer\RegularExpressionVersionConstraintParser();

        $versionConstraint = $parser->parse($value);

        self::assertSame(\trim($value), $versionConstraint->toString());
    }

    /**
     * @dataProvider provideValueWithSurroundingWhitespaceAndExpectedValue
     */
    public function testParseReturnsVersionConstraintWithoutSurroundingWhitespaceWhenValueHasSurroundingWhitespace(
        string $value,
        string $expectedValue
    ): void {
        $parser = new Composer\RegularExpressionVersionConstraintParser();

        $versionConstraint = $parser->parse($value);

        self::assertSame($expectedValue, $versionConstraint->toString());
    }

    /**
     * @return \Generator<string, array{0: string, 1: string}>
     */
    public static function provideValueWithSurroundingWhitespaceAndExpectedValue(): iterable
    {
        $values = [
            'leading-and-trailing-space' => [
                '  ^1.0  ',
                '^1.0',
            ],
            'leading-tab-and-trailing-new-line' => [
                "\t^1.0 || ^2.0\n",
                '^1.0 || ^2.0',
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
     * @dataProvider provideValueAndExpectedVersionConstraint
     */
    public function testParseReturnsMostSpecificVersionConstraint(
        string $value,
        Composer\VersionConstraint $expectedVersionConstraint
    ): void {
        $parser = new Composer\RegularExpressionVersionConstraintParser();

        $versionConstraint = $parser->parse($value);

        self::assertEquals($expectedVersionConstraint, $versionConstraint);
    }

    /**
     * @return \Generator<string, array{0: string, 1: Composer\VersionConstraint}>
     */
    public static function provideValueAndExpectedVersionConstraint(): iterable
    {
        $values = [
            'and-constraint' => [
                '>=1.0 <2.0',
                Composer\AndConstraint::fromString('>=1.0 <2.0'),
            ],
            'and-constraint-with-surrounding-whitespace' => [
                ' >=1.0,<2.0 ',
                Composer\AndConstraint::fromString('>=1.0,<2.0'),
            ],
            'or-constraint' => [
                '^1.0 || ^2.0',
                Composer\OrConstraint::fromString('^1.0 || ^2.0'),
            ],
            'single-version-constraint' => [
                '^1.0',
                Composer\CaretVersionRange::fromString('^1.0'),
            ],
            'single-version-constraint-with-surrounding-whitespace' => [
                ' 1.0 - 2.0 ',
                Composer\HyphenatedVersionRange::fromString('1.0 - 2.0'),
            ],
        ];

        foreach ($values as $key => [$value, $expectedVersionConstraint]) {
            yield $key => [
                $value,
                $expectedVersionConstraint,
            ];
        }
    }
}
