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
