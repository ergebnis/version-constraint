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
 * @covers \Ergebnis\VersionConstraint\Composer\StabilityFlagVersionConstraint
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
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidStabilityFlagVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\LessThanOrEqualVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\LessThanVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\NotEqualVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\SingleVersionConstraintParser
 * @uses \Ergebnis\VersionConstraint\Composer\StabilityFlag
 * @uses \Ergebnis\VersionConstraint\Composer\StabilityFlagVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\TildeVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\Version
 * @uses \Ergebnis\VersionConstraint\Composer\WildcardVersionRange
 */
final class StabilityFlagVersionConstraintTest extends Framework\TestCase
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
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\StabilityFlagVersionConstraintProvider::invalid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\TildeVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\WildcardVersionRangeProvider::valid
     */
    public function testFromStringThrowsInvalidStabilityFlagVersionConstraintWhenValueIsNotRecognizedByComposer(string $value): void
    {
        $this->expectException(Composer\InvalidStabilityFlagVersionConstraint::class);

        Composer\StabilityFlagVersionConstraint::fromString($value);
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\StabilityFlagVersionConstraintProvider::valid
     */
    public function testFromStringReturnsStabilityFlagVersionConstraintWhenValueIsRecognizedByComposer(string $value): void
    {
        $versionConstraint = Composer\StabilityFlagVersionConstraint::fromString($value);

        $result = \preg_match(
            '{^(?P<constraint>.*)@(?P<stabilityFlag>[^@]+)$}',
            $value,
            $matches,
        );

        self::assertSame(1, $result);
        self::assertSame($value, $versionConstraint->toString());
        self::assertSame($matches['constraint'], $versionConstraint->constraint()->toString());
        self::assertEquals(Composer\StabilityFlag::fromString($matches['stabilityFlag']), $versionConstraint->stabilityFlag());
    }

    /**
     * @dataProvider provideValueStabilityFlagAndExpectedValue
     */
    public function testWithStabilityFlagReturnsStabilityFlagVersionConstraintWithStabilityFlag(
        string $value,
        Composer\StabilityFlag $stabilityFlag,
        string $expectedValue
    ): void {
        $versionConstraint = Composer\StabilityFlagVersionConstraint::fromString($value);

        $mutated = $versionConstraint->withStabilityFlag($stabilityFlag);

        self::assertNotSame($versionConstraint, $mutated);
        self::assertEquals(Composer\StabilityFlagVersionConstraint::fromString($expectedValue), $mutated);
    }

    /**
     * @dataProvider provideValueStabilityFlagAndExpectedValue
     */
    public function testWithStabilityFlagReturnsStabilityFlagVersionConstraintWithEqualIntervals(
        string $value,
        Composer\StabilityFlag $stabilityFlag
    ): void {
        $versionConstraint = Composer\StabilityFlagVersionConstraint::fromString($value);

        $mutated = $versionConstraint->withStabilityFlag($stabilityFlag);

        self::assertTrue($mutated->intervals()->equals($versionConstraint->intervals()));
    }

    /**
     * @return \Generator<string, array{0: string, 1: Composer\StabilityFlag, 2: string}>
     */
    public static function provideValueStabilityFlagAndExpectedValue(): iterable
    {
        $values = [
            'caret-version-range' => [
                '^1.0@beta',
                Composer\StabilityFlag::fromString('dev'),
                '^1.0@dev',
            ],
            'caret-version-range-with-same-stability-flag' => [
                '^1.0@dev',
                Composer\StabilityFlag::fromString('dev'),
                '^1.0@dev',
            ],
            'commit-reference-version-constraint' => [
                'dev-main#a1b2c3d@dev',
                Composer\StabilityFlag::fromString('RC'),
                'dev-main#a1b2c3d@RC',
            ],
            'implied-any-version-constraint' => [
                '@dev',
                Composer\StabilityFlag::fromString('stable'),
                '@stable',
            ],
            'upper-case-stability-flag' => [
                '~1.2@Beta',
                Composer\StabilityFlag::fromString('ALPHA'),
                '~1.2@ALPHA',
            ],
        ];

        foreach ($values as $key => [$value, $stabilityFlag, $expectedValue]) {
            yield $key => [
                $value,
                $stabilityFlag,
                $expectedValue,
            ];
        }
    }
}
