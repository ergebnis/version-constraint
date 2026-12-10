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
 * @covers \Ergebnis\VersionConstraint\Composer\NumericVersion
 *
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidNumericVersion
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidVersion
 * @uses \Ergebnis\VersionConstraint\Composer\NormalizedVersion
 * @uses \Ergebnis\VersionConstraint\Composer\NumericVersionPrecision
 * @uses \Ergebnis\VersionConstraint\Composer\Pattern
 * @uses \Ergebnis\VersionConstraint\Composer\Version
 */
final class NumericVersionTest extends Framework\TestCase
{
    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\VersionProvider::invalid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\VersionProvider::validForComposerButNotVersions
     */
    public function testFromStringThrowsInvalidNumericVersionWhenValueIsNotRecognizedByComposer(string $value): void
    {
        $this->expectException(Composer\InvalidNumericVersion::class);

        Composer\NumericVersion::fromString($value);
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\VersionProvider::validButNotNumeric
     */
    public function testFromStringThrowsInvalidNumericVersionWhenValueIsVersionButNotNumeric(string $value): void
    {
        $this->expectException(Composer\InvalidNumericVersion::class);

        Composer\NumericVersion::fromString($value);
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\VersionProvider::validNumeric
     */
    public function testFromStringReturnsNumericVersionWhenValueIsNumericVersion(string $value): void
    {
        $numericVersion = Composer\NumericVersion::fromString($value);

        self::assertSame($value, $numericVersion->toString());
        self::assertEquals(Composer\Version::fromString($value), $numericVersion->toVersion());
    }

    /**
     * @dataProvider provideValueNumericVersionPrecisionAndExpectedValue
     */
    public function testWithPrecisionReturnsNumericVersionWithPrecision(
        string $value,
        Composer\NumericVersionPrecision $numericVersionPrecision,
        string $expectedValue
    ): void {
        $numericVersion = Composer\NumericVersion::fromString($value);

        $mutated = $numericVersion->withPrecision($numericVersionPrecision);

        self::assertNotSame($numericVersion, $mutated);
        self::assertEquals(Composer\NumericVersion::fromString($expectedValue), $mutated);
    }

    /**
     * @return \Generator<string, array{0: string, 1: Composer\NumericVersionPrecision, 2: string}>
     */
    public static function provideValueNumericVersionPrecisionAndExpectedValue(): iterable
    {
        $values = [
            'build-metadata' => [
                '1.2.3+build',
                Composer\NumericVersionPrecision::minor(),
                '1.2+build',
            ],
            'four-parts-patch' => [
                '1.2.3.4',
                Composer\NumericVersionPrecision::patch(),
                '1.2.3',
            ],
            'major-minor' => [
                '1',
                Composer\NumericVersionPrecision::minor(),
                '1.0',
            ],
            'major-minor-patch-major' => [
                '1.2.3',
                Composer\NumericVersionPrecision::major(),
                '1',
            ],
            'major-minor-patch-minor' => [
                '1.2.3',
                Composer\NumericVersionPrecision::minor(),
                '1.2',
            ],
            'major-patch' => [
                '1',
                Composer\NumericVersionPrecision::patch(),
                '1.0.0',
            ],
            'modifier-beta' => [
                '1.2.3-beta1',
                Composer\NumericVersionPrecision::minor(),
                '1.2-beta1',
            ],
            'modifier-dev' => [
                '1.0.0-dev',
                Composer\NumericVersionPrecision::major(),
                '1-dev',
            ],
            'modifier-rc-with-dot' => [
                '1.2.RC1',
                Composer\NumericVersionPrecision::patch(),
                '1.2.0.RC1',
            ],
            'prefix-lower-case' => [
                'v1.2.3',
                Composer\NumericVersionPrecision::minor(),
                'v1.2',
            ],
            'prefix-upper-case' => [
                'V1',
                Composer\NumericVersionPrecision::patch(),
                'V1.0.0',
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
     * @dataProvider provideValueAndSameNumericVersionPrecision
     */
    public function testWithPrecisionReturnsSameNumericVersionWhenNumericVersionHasPrecision(
        string $value,
        Composer\NumericVersionPrecision $numericVersionPrecision
    ): void {
        $numericVersion = Composer\NumericVersion::fromString($value);

        self::assertSame($numericVersion, $numericVersion->withPrecision($numericVersionPrecision));
    }

    /**
     * @return \Generator<string, array{0: string, 1: Composer\NumericVersionPrecision}>
     */
    public static function provideValueAndSameNumericVersionPrecision(): iterable
    {
        $values = [
            'major' => [
                '1',
                Composer\NumericVersionPrecision::major(),
            ],
            'major-minor-patch' => [
                '1.2.3',
                Composer\NumericVersionPrecision::patch(),
            ],
            'prefix-and-modifier' => [
                'v1.2-beta1',
                Composer\NumericVersionPrecision::minor(),
            ],
        ];

        foreach ($values as $key => [$value, $numericVersionPrecision]) {
            yield $key => [
                $value,
                $numericVersionPrecision,
            ];
        }
    }

    /**
     * @dataProvider provideValueThatIsNotNumericAndNumericVersionPrecision
     */
    public function testWithPrecisionReturnsSameNumericVersionWhenVersionIsNotNumeric(
        string $value,
        Composer\NumericVersionPrecision $numericVersionPrecision
    ): void {
        $numericVersion = Composer\NumericVersion::fromString($value);

        self::assertSame($numericVersion, $numericVersion->withPrecision($numericVersionPrecision));
    }

    /**
     * @return \Generator<string, array{0: string, 1: Composer\NumericVersionPrecision}>
     */
    public static function provideValueThatIsNotNumericAndNumericVersionPrecision(): iterable
    {
        $values = [
            'date-without-separators-lengthened' => [
                '20231231',
                Composer\NumericVersionPrecision::minor(),
            ],
            'numeric-branch-lengthened' => [
                '1.x-dev',
                Composer\NumericVersionPrecision::minor(),
            ],
            'numeric-branch-shortened' => [
                '1.2.3.x-dev',
                Composer\NumericVersionPrecision::minor(),
            ],
            'numeric-branch-with-asterisk-lengthened' => [
                '1.*-dev',
                Composer\NumericVersionPrecision::patch(),
            ],
            'numeric-branch-with-prefix-shortened' => [
                'v1.2.x-dev',
                Composer\NumericVersionPrecision::major(),
            ],
        ];

        foreach ($values as $key => [$value, $numericVersionPrecision]) {
            yield $key => [
                $value,
                $numericVersionPrecision,
            ];
        }
    }

    public function testWithoutPrefixReturnsNumericVersionWithoutPrefixWhenNumericVersionHasPrefix(): void
    {
        $numericVersion = Composer\NumericVersion::fromString('V4.0');

        $mutated = $numericVersion->withoutPrefix();

        self::assertNotSame($numericVersion, $mutated);
        self::assertEquals(Composer\NumericVersion::fromString('4.0'), $mutated);
    }

    public function testWithoutPrefixReturnsSameNumericVersionWhenNumericVersionHasNoPrefix(): void
    {
        $numericVersion = Composer\NumericVersion::fromString('4.0');

        self::assertSame($numericVersion, $numericVersion->withoutPrefix());
    }

    public function testWithoutPrefixReturnsNumericVersionWithEqualNormalizedVersion(): void
    {
        $numericVersion = Composer\NumericVersion::fromString('v4.0');

        $mutated = $numericVersion->withoutPrefix();

        self::assertTrue($mutated->toVersion()->toNormalizedVersion()->equals($numericVersion->toVersion()->toNormalizedVersion()));
    }
}
