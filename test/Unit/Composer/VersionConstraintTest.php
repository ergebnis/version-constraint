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
 * @covers \Ergebnis\VersionConstraint\Composer\VersionConstraint
 *
 * @uses \Ergebnis\VersionConstraint\Composer\AndConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\AnyVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\CaretVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\CommitReferenceVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\Comparison
 * @uses \Ergebnis\VersionConstraint\Composer\ExactVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\GreaterThanOrEqualVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\GreaterThanVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\HyphenatedVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\InlineAliasVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidAndConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidOrConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\LessThanOrEqualVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\LessThanVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\NotEqualVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\OrConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\SingleVersionConstraintParser
 * @uses \Ergebnis\VersionConstraint\Composer\StabilityFlagVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\TildeVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\Version
 * @uses \Ergebnis\VersionConstraint\Composer\WildcardVersionRange
 */
final class VersionConstraintTest extends Framework\TestCase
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
    public function testFromStringThrowsInvalidVersionConstraintWhenValueIsNotRecognizedByComposer(string $value): void
    {
        $this->expectException(Composer\InvalidVersionConstraint::class);

        Composer\VersionConstraint::fromString($value);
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
    public function testFromStringReturnsVersionConstraintWhenValueIsRecognizedByComposer(string $value): void
    {
        $versionConstraint = Composer\VersionConstraint::fromString($value);

        self::assertSame($value, $versionConstraint->toString());
    }

    public function testFromStringReturnsVersionConstraintWithWhitespaceAndOrConstraint(): void
    {
        $versionConstraint = Composer\VersionConstraint::fromString(' >=1.0 <1.5 || ^2.0  ');

        self::assertSame(' ', $versionConstraint->leadingWhitespace());
        self::assertSame('  ', $versionConstraint->trailingWhitespace());
        self::assertSame('>=1.0 <1.5 || ^2.0', $versionConstraint->orConstraint()->toString());
    }

    public function testWithoutSurroundingWhitespaceReturnsVersionConstraintWithoutLeadingAndTrailingWhitespace(): void
    {
        $versionConstraint = Composer\VersionConstraint::fromString(' ^4.0 ')->withoutSurroundingWhitespace();

        self::assertSame('^4.0', $versionConstraint->toString());
    }

    public function testWithOrConstraintReturnsVersionConstraintWithOrConstraintAndSurroundingWhitespace(): void
    {
        $versionConstraint = Composer\VersionConstraint::fromString(' ^5.0 || ^4.0 ');

        $changed = $versionConstraint->withOrConstraint(Composer\OrConstraint::fromString('^4.0 || ^5.0'));

        self::assertSame(' ^4.0 || ^5.0 ', $changed->toString());
    }
}
