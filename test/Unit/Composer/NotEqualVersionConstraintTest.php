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
 * @covers \Ergebnis\VersionConstraint\Composer\NotEqualVersionConstraint
 *
 * @uses \Ergebnis\VersionConstraint\Composer\Comparison
 * @uses \Ergebnis\VersionConstraint\Composer\ComparisonOperator
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidNotEqualVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\Version
 */
final class NotEqualVersionConstraintTest extends Framework\TestCase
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
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\StabilityFlagVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\TildeVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\WildcardVersionRangeProvider::valid
     */
    public function testFromStringThrowsInvalidNotEqualVersionConstraintWhenValueIsNotRecognizedByComposer(string $value): void
    {
        $this->expectException(Composer\InvalidNotEqualVersionConstraint::class);

        Composer\NotEqualVersionConstraint::fromString($value);
    }

    /**
     * @dataProvider provideValueOperatorAndVersion
     */
    public function testFromStringReturnsNotEqualVersionConstraintWhenValueIsRecognizedByComposer(
        string $value,
        Composer\ComparisonOperator $operator,
        Composer\Version $version
    ): void {
        $versionConstraint = Composer\NotEqualVersionConstraint::fromString($value);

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
            'not-equal-branch-dev-main' => [
                '!=dev-main',
                Composer\ComparisonOperator::fromString('!='),
                Composer\Version::fromString('dev-main'),
            ],
            'not-equal-exclamation-major-one-minor-zero' => [
                '!=1.0',
                Composer\ComparisonOperator::fromString('!='),
                Composer\Version::fromString('1.0'),
            ],
            'not-equal-exclamation-whitespace-major-one-minor-zero' => [
                '!= 1.0',
                Composer\ComparisonOperator::fromString('!='),
                Composer\Version::fromString('1.0'),
            ],
            'not-equal-less-than-greater-than-major-one-minor-zero' => [
                '<>1.0',
                Composer\ComparisonOperator::fromString('<>'),
                Composer\Version::fromString('1.0'),
            ],
            'not-equal-v-major-one-minor-patch' => [
                '!=v1.2.3',
                Composer\ComparisonOperator::fromString('!='),
                Composer\Version::fromString('v1.2.3'),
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

    public function testWithVersionThrowsInvalidNotEqualVersionConstraintWhenValueWithVersionIsNotRecognizedByComposer(): void
    {
        $versionConstraint = Composer\NotEqualVersionConstraint::fromString('!= 1.0@dev');

        $version = Composer\Version::fromString('main-dev');

        $this->expectException(Composer\InvalidNotEqualVersionConstraint::class);

        $versionConstraint->withVersion($version);
    }

    public function testWithVersionReturnsNotEqualVersionConstraintWithVersion(): void
    {
        $versionConstraint = Composer\NotEqualVersionConstraint::fromString('<>v4.0');

        $version = Composer\Version::fromString('4.0');

        $mutated = $versionConstraint->withVersion($version);

        self::assertNotSame($versionConstraint, $mutated);
        self::assertEquals(Composer\NotEqualVersionConstraint::fromString('<>4.0'), $mutated);
    }

    public function testWithVersionReturnsNotEqualVersionConstraintWithDifferentIntervalsWhenVersionIsDifferent(): void
    {
        $versionConstraint = Composer\NotEqualVersionConstraint::fromString('!=4.0');

        $version = Composer\Version::fromString('5.0');

        $mutated = $versionConstraint->withVersion($version);

        self::assertFalse($mutated->intervals()->equals($versionConstraint->intervals()));
    }

    public function testWithVersionReturnsNotEqualVersionConstraintWithEqualIntervalsWhenVersionIsEquivalent(): void
    {
        $versionConstraint = Composer\NotEqualVersionConstraint::fromString('!=v4.0');

        $version = Composer\Version::fromString('4.0');

        $mutated = $versionConstraint->withVersion($version);

        self::assertTrue($mutated->intervals()->equals($versionConstraint->intervals()));
    }
}
