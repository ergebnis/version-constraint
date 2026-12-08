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
 * @covers \Ergebnis\VersionConstraint\Composer\CaretVersionRange
 *
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidCaretVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\NumericVersion
 * @uses \Ergebnis\VersionConstraint\Composer\NumericVersionPrecision
 * @uses \Ergebnis\VersionConstraint\Composer\Version
 */
final class CaretVersionRangeTest extends Framework\TestCase
{
    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\AnyVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\CaretVersionRangeProvider::invalid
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
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\WildcardVersionRangeProvider::valid
     */
    public function testFromStringThrowsInvalidCaretVersionRangeWhenValueIsNotRecognizedByComposer(string $value): void
    {
        $this->expectException(Composer\InvalidCaretVersionRange::class);

        Composer\CaretVersionRange::fromString($value);
    }

    public function testFromStringThrowsInvalidCaretVersionRangeWhenValueEndsWithNewLineAndHasNoStability(): void
    {
        $this->expectException(Composer\InvalidCaretVersionRange::class);

        Composer\CaretVersionRange::fromString("^1\n");
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\CaretVersionRangeProvider::valid
     */
    public function testFromStringReturnsCaretVersionRangeWhenValueIsRecognizedByComposer(string $value): void
    {
        $versionConstraint = Composer\CaretVersionRange::fromString($value);

        self::assertSame($value, $versionConstraint->toString());

        $expectedVersion = Composer\NumericVersion::fromString((string) \preg_replace(
            '{^\^}',
            '',
            $value,
        ));

        self::assertEquals($expectedVersion, $versionConstraint->version());
    }

    /**
     * @dataProvider provideValueEndingWithNewLineAndHavingStability
     */
    public function testFromStringReturnsCaretVersionRangeWhenValueEndsWithNewLineAndHasStability(string $value): void
    {
        $versionConstraint = Composer\CaretVersionRange::fromString($value);

        self::assertSame($value, $versionConstraint->toString());
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueEndingWithNewLineAndHavingStability(): iterable
    {
        $values = [
            'branch' => "^1.x-dev\n",
            'dev' => "^1-dev\n",
            'stability' => "^1-beta\n",
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    public function testWithVersionThrowsInvalidCaretVersionRangeWhenValueWithVersionIsNotRecognizedByComposer(): void
    {
        $versionConstraint = Composer\CaretVersionRange::fromString("^1-beta\n");

        $numericVersion = Composer\NumericVersion::fromString('1.0');

        $this->expectException(Composer\InvalidCaretVersionRange::class);

        $versionConstraint->withVersion($numericVersion);
    }

    public function testWithVersionReturnsCaretVersionRangeWithVersion(): void
    {
        $versionConstraint = Composer\CaretVersionRange::fromString('^v4.0');

        $numericVersion = Composer\NumericVersion::fromString('4.0');

        $mutated = $versionConstraint->withVersion($numericVersion);

        self::assertNotSame($versionConstraint, $mutated);
        self::assertEquals(Composer\CaretVersionRange::fromString('^4.0'), $mutated);
    }

    public function testWithVersionReturnsCaretVersionRangeWithVersionAndTrailingNewLine(): void
    {
        $versionConstraint = Composer\CaretVersionRange::fromString("^v1-beta\n");

        $numericVersion = Composer\NumericVersion::fromString('1-beta');

        $mutated = $versionConstraint->withVersion($numericVersion);

        self::assertNotSame($versionConstraint, $mutated);
        self::assertEquals(Composer\CaretVersionRange::fromString("^1-beta\n"), $mutated);
    }

    public function testWithVersionReturnsCaretVersionRangeWithDifferentIntervalsWhenNumericVersionIsDifferent(): void
    {
        $versionConstraint = Composer\CaretVersionRange::fromString('^4.1');

        $numericVersion = Composer\NumericVersion::fromString('5.1');

        $mutated = $versionConstraint->withVersion($numericVersion);

        self::assertFalse($mutated->intervals()->equals($versionConstraint->intervals()));
    }

    public function testWithVersionReturnsCaretVersionRangeWithEqualIntervalsWhenNumericVersionIsEquivalent(): void
    {
        $versionConstraint = Composer\CaretVersionRange::fromString('^v4.1');

        $numericVersion = Composer\NumericVersion::fromString('4.1');

        $mutated = $versionConstraint->withVersion($numericVersion);

        self::assertTrue($mutated->intervals()->equals($versionConstraint->intervals()));
    }

    /**
     * @dataProvider provideValueNumericVersionPrecisionAndExpectedValueWithDifferentIntervals
     */
    public function testWithVersionReturnsCaretVersionRangeWithDifferentIntervalsWhenNumericVersionHasDifferentPrecision(
        string $value,
        Composer\NumericVersionPrecision $numericVersionPrecision,
        string $expectedValue
    ): void {
        $caretVersionRange = Composer\CaretVersionRange::fromString($value);

        $mutated = $caretVersionRange->withVersion($caretVersionRange->version()->withPrecision($numericVersionPrecision));

        self::assertSame($expectedValue, $mutated->toString());
        self::assertFalse($mutated->intervals()->equals($caretVersionRange->intervals()));
    }

    /**
     * @return \Generator<string, array{0: string, 1: Composer\NumericVersionPrecision, 2: string}>
     */
    public static function provideValueNumericVersionPrecisionAndExpectedValueWithDifferentIntervals(): iterable
    {
        $values = [
            'major-minor-patch-to-minor' => [
                '^1.2.3',
                Composer\NumericVersionPrecision::minor(),
                '^1.2',
            ],
            'major-minor-to-major' => [
                '^1.2',
                Composer\NumericVersionPrecision::major(),
                '^1',
            ],
            'zero-major-zero-minor-patch-to-minor' => [
                '^0.0.1',
                Composer\NumericVersionPrecision::minor(),
                '^0.0',
            ],
        ];

        foreach ($values as $key => [$value, $numericVersionPrecision, $expectedValue]) {
            yield $key => [
                $value,
                $numericVersionPrecision,
                $expectedValue,
            ];
        }
    }

    /**
     * @dataProvider provideValueNumericVersionPrecisionAndExpectedValueWithEqualIntervals
     */
    public function testWithVersionReturnsCaretVersionRangeWithEqualIntervalsWhenNumericVersionHasDifferentPrecision(
        string $value,
        Composer\NumericVersionPrecision $numericVersionPrecision,
        string $expectedValue
    ): void {
        $caretVersionRange = Composer\CaretVersionRange::fromString($value);

        $mutated = $caretVersionRange->withVersion($caretVersionRange->version()->withPrecision($numericVersionPrecision));

        self::assertSame($expectedValue, $mutated->toString());
        self::assertTrue($mutated->intervals()->equals($caretVersionRange->intervals()));
    }

    /**
     * @return \Generator<string, array{0: string, 1: Composer\NumericVersionPrecision, 2: string}>
     */
    public static function provideValueNumericVersionPrecisionAndExpectedValueWithEqualIntervals(): iterable
    {
        $values = [
            'major-minor-zero-patch-to-minor' => [
                '^1.2.0',
                Composer\NumericVersionPrecision::minor(),
                '^1.2',
            ],
            'major-to-patch' => [
                '^1',
                Composer\NumericVersionPrecision::patch(),
                '^1.0.0',
            ],
            'major-zero-minor-zero-patch-to-major' => [
                '^1.0.0',
                Composer\NumericVersionPrecision::major(),
                '^1',
            ],
        ];

        foreach ($values as $key => [$value, $numericVersionPrecision, $expectedValue]) {
            yield $key => [
                $value,
                $numericVersionPrecision,
                $expectedValue,
            ];
        }
    }
}
