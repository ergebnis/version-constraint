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
     * @dataProvider provideValueAndConstraintNotRecognizedByComposer
     */
    public function testWithConstraintThrowsInvalidStabilityFlagVersionConstraintWhenResultIsNotRecognizedByComposer(
        string $value,
        Composer\SingleVersionConstraint $constraint
    ): void {
        $stabilityFlagVersionConstraint = Composer\StabilityFlagVersionConstraint::fromString($value);

        $this->expectException(Composer\InvalidStabilityFlagVersionConstraint::class);

        $stabilityFlagVersionConstraint->withConstraint($constraint);
    }

    /**
     * @return \Generator<string, array{0: string, 1: Composer\SingleVersionConstraint}>
     */
    public static function provideValueAndConstraintNotRecognizedByComposer(): iterable
    {
        $values = [
            'greater-than-or-equal-version-range-with-space' => [
                '^1.0@dev',
                Composer\GreaterThanOrEqualVersionRange::fromString('>= 1.0'),
            ],
            'hyphenated-version-range' => [
                '^1.0@dev',
                Composer\HyphenatedVersionRange::fromString('1.0 - 2.0'),
            ],
            'inline-alias-version-constraint' => [
                '^1.0@dev',
                Composer\InlineAliasVersionConstraint::fromString('dev-main as 1.0.x-dev'),
            ],
            'stability-flag-version-constraint' => [
                '^1.0@dev',
                Composer\StabilityFlagVersionConstraint::fromString('^2.0@beta'),
            ],
        ];

        foreach ($values as $key => [$value, $constraint]) {
            yield $key => [
                $value,
                $constraint,
            ];
        }
    }

    /**
     * @dataProvider provideValueConstraintAndExpectedValueWithDifferentIntervals
     */
    public function testWithConstraintReturnsStabilityFlagVersionConstraintWithDifferentIntervals(
        string $value,
        Composer\SingleVersionConstraint $constraint,
        string $expectedValue
    ): void {
        $stabilityFlagVersionConstraint = Composer\StabilityFlagVersionConstraint::fromString($value);

        $mutated = $stabilityFlagVersionConstraint->withConstraint($constraint);

        self::assertEquals(Composer\StabilityFlagVersionConstraint::fromString($expectedValue), $mutated);
        self::assertFalse($mutated->intervals()->equals($stabilityFlagVersionConstraint->intervals()));
    }

    /**
     * @return \Generator<string, array{0: string, 1: Composer\SingleVersionConstraint, 2: string}>
     */
    public static function provideValueConstraintAndExpectedValueWithDifferentIntervals(): iterable
    {
        $values = [
            'caret-version-range-to-caret-version-range' => [
                '^1.0@beta',
                Composer\CaretVersionRange::fromString('^2.0'),
                '^2.0@beta',
            ],
            'caret-version-range-to-implied-any-version-constraint' => [
                '^1.0@dev',
                Composer\AnyVersionConstraint::implied(),
                '@dev',
            ],
            'implied-any-version-constraint-to-commit-reference-version-constraint' => [
                '@dev',
                Composer\CommitReferenceVersionConstraint::fromString('dev-main#abc123'),
                'dev-main#abc123@dev',
            ],
        ];

        foreach ($values as $key => [$value, $constraint, $expectedValue]) {
            yield $key => [
                $value,
                $constraint,
                $expectedValue,
            ];
        }
    }

    /**
     * @dataProvider provideValueConstraintAndExpectedValueWithEqualIntervals
     */
    public function testWithConstraintReturnsStabilityFlagVersionConstraintWithEqualIntervals(
        string $value,
        Composer\SingleVersionConstraint $constraint,
        string $expectedValue
    ): void {
        $stabilityFlagVersionConstraint = Composer\StabilityFlagVersionConstraint::fromString($value);

        $mutated = $stabilityFlagVersionConstraint->withConstraint($constraint);

        self::assertEquals(Composer\StabilityFlagVersionConstraint::fromString($expectedValue), $mutated);
        self::assertTrue($mutated->intervals()->equals($stabilityFlagVersionConstraint->intervals()));
    }

    /**
     * @return \Generator<string, array{0: string, 1: Composer\SingleVersionConstraint, 2: string}>
     */
    public static function provideValueConstraintAndExpectedValueWithEqualIntervals(): iterable
    {
        $values = [
            'caret-version-range-to-caret-version-range-with-patch' => [
                '^1.0@beta',
                Composer\CaretVersionRange::fromString('^1.0.0'),
                '^1.0.0@beta',
            ],
            'caret-version-range-to-tilde-version-range' => [
                '^1.0@dev',
                Composer\TildeVersionRange::fromString('~1.0'),
                '~1.0@dev',
            ],
            'implied-any-version-constraint-to-any-version-constraint' => [
                '@dev',
                Composer\AnyVersionConstraint::fromString('*'),
                '*@dev',
            ],
        ];

        foreach ($values as $key => [$value, $constraint, $expectedValue]) {
            yield $key => [
                $value,
                $constraint,
                $expectedValue,
            ];
        }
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
