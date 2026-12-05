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
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\GreaterThanOrEqualVersionRangeProvider::valid
     */
    public function testFromStringReturnsGreaterThanOrEqualVersionRangeWhenValueIsRecognizedByComposer(string $value): void
    {
        $versionConstraint = Composer\GreaterThanOrEqualVersionRange::fromString($value);

        self::assertSame($value, $versionConstraint->toString());

        $expectedVersion = Composer\Version::fromString((string) \preg_replace(
            '{^(<>|!=|>=?|<=?|==?)?\s*| +as +\S+$|@\w+$}',
            '',
            $value,
        ));

        self::assertEquals($expectedVersion, $versionConstraint->version());

        $expectedOperator = (string) \preg_replace(
            '{^(<>|!=|>=?|<=?|==?)?.*$}s',
            '$1',
            $value,
        );

        self::assertSame($expectedOperator, $versionConstraint->operator());
    }

    public function testWithVersionReturnsGreaterThanOrEqualVersionRangeWithVersion(): void
    {
        $versionConstraint = Composer\GreaterThanOrEqualVersionRange::fromString('>= v4.0 as 4.0')->withVersion(Composer\Version::fromString('4.0'));

        self::assertSame('>= 4.0 as 4.0', $versionConstraint->toString());
    }
}
