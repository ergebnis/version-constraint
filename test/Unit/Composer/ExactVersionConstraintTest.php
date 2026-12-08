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
 * @covers \Ergebnis\VersionConstraint\Composer\ExactVersionConstraint
 *
 * @uses \Ergebnis\VersionConstraint\Composer\Comparison
 * @uses \Ergebnis\VersionConstraint\Composer\ComparisonOperator
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidExactVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\Version
 */
final class ExactVersionConstraintTest extends Framework\TestCase
{
    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\AnyVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\CaretVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\CommitReferenceVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\ExactVersionConstraintProvider::invalid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\GreaterThanOrEqualVersionRangeProvider::valid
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
    public function testFromStringThrowsInvalidExactVersionConstraintWhenValueIsNotRecognizedByComposer(string $value): void
    {
        $this->expectException(Composer\InvalidExactVersionConstraint::class);

        Composer\ExactVersionConstraint::fromString($value);
    }

    /**
     * @dataProvider provideValueContainingSeparator
     */
    public function testFromStringThrowsInvalidExactVersionConstraintWhenValueContainsSeparator(string $value): void
    {
        $this->expectException(Composer\InvalidExactVersionConstraint::class);

        Composer\ExactVersionConstraint::fromString($value);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueContainingSeparator(): iterable
    {
        $values = [
            'comma' => 'dev-a,^1.0',
            'pipe' => 'dev-a|^1.0',
            'whitespace' => 'dev-a ^1.0',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideValueOperatorAndVersion
     */
    public function testFromStringReturnsExactVersionConstraintWhenValueIsRecognizedByComposer(
        string $value,
        Composer\ComparisonOperator $operator,
        Composer\Version $version
    ): void {
        $versionConstraint = Composer\ExactVersionConstraint::fromString($value);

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
            'exact-branch-comma-dash' => [
                'dev-a,-b',
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('dev-a,-b'),
            ],
            'exact-branch-dev-main' => [
                'dev-main',
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('dev-main'),
            ],
            'exact-branch-master' => [
                'master',
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('master'),
            ],
            'exact-branch-with-dev-suffix' => [
                'main-dev',
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('main-dev'),
            ],
            'exact-branch-with-slash-and-dev-suffix' => [
                'feature/foo-dev',
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('feature/foo-dev'),
            ],
            'exact-date' => [
                '2010-01-02',
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('2010-01-02'),
            ],
            'exact-equal-equal-major-one-minor-zero' => [
                '==1.0',
                Composer\ComparisonOperator::fromString('=='),
                Composer\Version::fromString('1.0'),
            ],
            'exact-equal-major-one-minor-zero' => [
                '=1.0',
                Composer\ComparisonOperator::fromString('='),
                Composer\Version::fromString('1.0'),
            ],
            'exact-equal-whitespace-major-one-minor-zero' => [
                '= 1.0',
                Composer\ComparisonOperator::fromString('='),
                Composer\Version::fromString('1.0'),
            ],
            'exact-major-one' => [
                '1',
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('1'),
            ],
            'exact-major-one-minor' => [
                '1.2',
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('1.2'),
            ],
            'exact-major-one-minor-patch' => [
                '1.2.3',
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('1.2.3'),
            ],
            'exact-major-one-minor-patch-extra' => [
                '1.2.3.4',
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('1.2.3.4'),
            ],
            'exact-major-one-minor-x-dev' => [
                '1.x-dev',
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('1.x-dev'),
            ],
            'exact-major-one-minor-zero-and-build-metadata' => [
                '1.0+build',
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('1.0+build'),
            ],
            'exact-major-one-minor-zero-stability-beta' => [
                '1.0-beta',
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('1.0-beta'),
            ],
            'exact-major-zero' => [
                '0',
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('0'),
            ],
            'exact-uppercase-v-major-one' => [
                'V1',
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('V1'),
            ],
            'exact-v-major-one' => [
                'v1',
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('v1'),
            ],
            'exact-v-major-one-minor' => [
                'v1.2',
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('v1.2'),
            ],
            'exact-v-major-one-minor-patch' => [
                'v1.2.3',
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('v1.2.3'),
            ],
            'exact-v-major-one-minor-patch-extra' => [
                'v1.2.3.4',
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('v1.2.3.4'),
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

    public function testWithVersionThrowsInvalidExactVersionConstraintWhenValueWithVersionIsNotRecognizedByComposer(): void
    {
        $versionConstraint = Composer\ExactVersionConstraint::fromString('== 1.0@dev');

        $version = Composer\Version::fromString('main-dev');

        $this->expectException(Composer\InvalidExactVersionConstraint::class);

        $versionConstraint->withVersion($version);
    }

    public function testWithVersionReturnsExactVersionConstraintWithVersion(): void
    {
        $versionConstraint = Composer\ExactVersionConstraint::fromString('== v4.0@dev');

        $version = Composer\Version::fromString('4.0');

        $mutated = $versionConstraint->withVersion($version);

        self::assertNotSame($versionConstraint, $mutated);
        self::assertEquals(Composer\ExactVersionConstraint::fromString('== 4.0@dev'), $mutated);
    }

    public function testWithVersionReturnsExactVersionConstraintWithBranchWithDevPrefix(): void
    {
        $versionConstraint = Composer\ExactVersionConstraint::fromString('main-dev');

        $version = Composer\Version::fromString('dev-main');

        $mutated = $versionConstraint->withVersion($version);

        self::assertNotSame($versionConstraint, $mutated);
        self::assertEquals(Composer\ExactVersionConstraint::fromString('dev-main'), $mutated);
    }

    public function testWithVersionReturnsExactVersionConstraintWithDifferentIntervalsWhenVersionIsDifferent(): void
    {
        $versionConstraint = Composer\ExactVersionConstraint::fromString('4.0');

        $version = Composer\Version::fromString('5.0');

        $mutated = $versionConstraint->withVersion($version);

        self::assertFalse($mutated->intervals()->equals($versionConstraint->intervals()));
    }

    public function testWithVersionReturnsExactVersionConstraintWithEqualIntervalsWhenVersionIsEquivalent(): void
    {
        $versionConstraint = Composer\ExactVersionConstraint::fromString('v4.0');

        $version = Composer\Version::fromString('4.0');

        $mutated = $versionConstraint->withVersion($version);

        self::assertTrue($mutated->intervals()->equals($versionConstraint->intervals()));
    }
}
