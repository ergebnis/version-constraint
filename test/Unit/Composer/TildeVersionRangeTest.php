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
 * @covers \Ergebnis\VersionConstraint\Composer\TildeVersionRange
 *
 * @uses \Ergebnis\VersionConstraint\Composer\CaretVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidTildeVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\NumericVersion
 * @uses \Ergebnis\VersionConstraint\Composer\Version
 */
final class TildeVersionRangeTest extends Framework\TestCase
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
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\StabilityFlagVersionConstraintProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\TildeVersionRangeProvider::invalid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\WildcardVersionRangeProvider::valid
     */
    public function testFromStringThrowsInvalidTildeVersionRangeWhenValueIsNotRecognizedByComposer(string $value): void
    {
        $this->expectException(Composer\InvalidTildeVersionRange::class);

        Composer\TildeVersionRange::fromString($value);
    }

    public function testFromStringThrowsInvalidTildeVersionRangeWhenValueEndsWithNewLineAndHasNoStability(): void
    {
        $this->expectException(Composer\InvalidTildeVersionRange::class);

        Composer\TildeVersionRange::fromString("~1\n");
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\TildeVersionRangeProvider::valid
     */
    public function testFromStringReturnsTildeVersionRangeWhenValueIsRecognizedByComposer(string $value): void
    {
        $versionConstraint = Composer\TildeVersionRange::fromString($value);

        self::assertSame($value, $versionConstraint->toString());

        $expectedVersion = Composer\NumericVersion::fromString((string) \preg_replace(
            '{^~}',
            '',
            $value,
        ));

        self::assertEquals($expectedVersion, $versionConstraint->version());
    }

    /**
     * @dataProvider provideValueEndingWithNewLineAndHavingStability
     */
    public function testFromStringReturnsTildeVersionRangeWhenValueEndsWithNewLineAndHasStability(string $value): void
    {
        $versionConstraint = Composer\TildeVersionRange::fromString($value);

        self::assertSame($value, $versionConstraint->toString());
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueEndingWithNewLineAndHavingStability(): iterable
    {
        $values = [
            'branch' => "~1.x-dev\n",
            'dev' => "~1-dev\n",
            'stability' => "~1-beta\n",
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    public function testWithVersionThrowsInvalidTildeVersionRangeWhenValueWithVersionIsNotRecognizedByComposer(): void
    {
        $versionConstraint = Composer\TildeVersionRange::fromString("~1-beta\n");

        $numericVersion = Composer\NumericVersion::fromString('1.0');

        $this->expectException(Composer\InvalidTildeVersionRange::class);

        $versionConstraint->withVersion($numericVersion);
    }

    public function testWithVersionReturnsTildeVersionRangeWithVersion(): void
    {
        $versionConstraint = Composer\TildeVersionRange::fromString('~v4.1');

        $numericVersion = Composer\NumericVersion::fromString('4.1');

        $mutated = $versionConstraint->withVersion($numericVersion);

        self::assertNotSame($versionConstraint, $mutated);
        self::assertEquals(Composer\TildeVersionRange::fromString('~4.1'), $mutated);
    }

    public function testWithVersionReturnsTildeVersionRangeWithVersionAndTrailingNewLine(): void
    {
        $versionConstraint = Composer\TildeVersionRange::fromString("~v1-beta\n");

        $numericVersion = Composer\NumericVersion::fromString('1-beta');

        $mutated = $versionConstraint->withVersion($numericVersion);

        self::assertNotSame($versionConstraint, $mutated);
        self::assertEquals(Composer\TildeVersionRange::fromString("~1-beta\n"), $mutated);
    }

    public function testWithVersionReturnsTildeVersionRangeWithDifferentIntervalsWhenNumericVersionIsDifferent(): void
    {
        $versionConstraint = Composer\TildeVersionRange::fromString('~4.1');

        $numericVersion = Composer\NumericVersion::fromString('5.1');

        $mutated = $versionConstraint->withVersion($numericVersion);

        self::assertFalse($mutated->intervals()->equals($versionConstraint->intervals()));
    }

    public function testWithVersionReturnsTildeVersionRangeWithEqualIntervalsWhenNumericVersionIsEquivalent(): void
    {
        $versionConstraint = Composer\TildeVersionRange::fromString('~v4.1');

        $numericVersion = Composer\NumericVersion::fromString('4.1');

        $mutated = $versionConstraint->withVersion($numericVersion);

        self::assertTrue($mutated->intervals()->equals($versionConstraint->intervals()));
    }

    /**
     * @dataProvider provideTildeVersionRangeAndCaretVersionRangeWithDifferentIntervals
     */
    public function testToCaretVersionRangeReturnsCaretVersionRangeWithDifferentIntervals(
        string $value,
        string $expectedValue
    ): void {
        $tildeVersionRange = Composer\TildeVersionRange::fromString($value);

        $caretVersionRange = $tildeVersionRange->toCaretVersionRange();

        self::assertSame($expectedValue, $caretVersionRange->toString());
        self::assertFalse($caretVersionRange->intervals()->equals($tildeVersionRange->intervals()));
    }

    /**
     * @return \Generator<string, array{0: string, 1: string}>
     */
    public static function provideTildeVersionRangeAndCaretVersionRangeWithDifferentIntervals(): iterable
    {
        $values = [
            'major-minor-patch' => [
                '~1.2.3',
                '^1.2.3',
            ],
            'major-minor-zero-patch' => [
                '~1.2.0',
                '^1.2.0',
            ],
            'zero-major-minor' => [
                '~0.1',
                '^0.1',
            ],
        ];

        foreach ($values as $key => [$tildeVersionRange, $caretVersionRange]) {
            yield $key => [
                $tildeVersionRange,
                $caretVersionRange,
            ];
        }
    }

    /**
     * @dataProvider provideTildeVersionRangeAndCaretVersionRangeWithEqualIntervals
     */
    public function testToCaretVersionRangeReturnsCaretVersionRangeWithEqualIntervals(
        string $value,
        string $expectedValue
    ): void {
        $tildeVersionRange = Composer\TildeVersionRange::fromString($value);

        $caretVersionRange = $tildeVersionRange->toCaretVersionRange();

        self::assertSame($expectedValue, $caretVersionRange->toString());
        self::assertTrue($caretVersionRange->intervals()->equals($tildeVersionRange->intervals()));
    }

    /**
     * @return \Generator<string, array{0: string, 1: string}>
     */
    public static function provideTildeVersionRangeAndCaretVersionRangeWithEqualIntervals(): iterable
    {
        $values = [
            'major' => [
                '~1',
                '^1',
            ],
            'major-minor' => [
                '~1.2',
                '^1.2',
            ],
            'zero-major' => [
                '~0',
                '^0',
            ],
        ];

        foreach ($values as $key => [$tildeVersionRange, $caretVersionRange]) {
            yield $key => [
                $tildeVersionRange,
                $caretVersionRange,
            ];
        }
    }
}
