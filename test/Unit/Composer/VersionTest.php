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

use Composer\Semver;
use Ergebnis\VersionConstraint\Composer;
use PHPUnit\Framework;

/**
 * @covers \Ergebnis\VersionConstraint\Composer\Version
 *
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidVersion
 * @uses \Ergebnis\VersionConstraint\Composer\NormalizedVersion
 * @uses \Ergebnis\VersionConstraint\Composer\Pattern
 */
final class VersionTest extends Framework\TestCase
{
    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\VersionProvider::invalid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\VersionProvider::validForComposerButNotVersions
     */
    public function testFromStringThrowsInvalidVersionWhenValueIsNotRecognizedByComposer(string $value): void
    {
        $this->expectException(Composer\InvalidVersion::class);

        Composer\Version::fromString($value);
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\VersionProvider::validButNotNumeric
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\VersionProvider::validNumeric
     */
    public function testFromStringReturnsVersionWhenValueIsRecognizedByComposer(string $value): void
    {
        $version = Composer\Version::fromString($value);

        self::assertSame($value, $version->toString());
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\VersionProvider::validButNotNumeric
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\VersionProvider::validNumeric
     */
    public function testToNormalizedVersionReturnsVersionNormalizedByComposer(string $value): void
    {
        $version = Composer\Version::fromString($value);

        $versionParser = new Semver\VersionParser();

        self::assertSame($versionParser->normalize($value), $version->toNormalizedVersion()->toString());
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\VersionProvider::validBranchesWithDevSuffix
     */
    public function testToNormalizedVersionReturnsBranchWithDevPrefixWhenValueIsBranchWithDevSuffix(string $value): void
    {
        $version = Composer\Version::fromString($value);

        $versionParser = new Semver\VersionParser();

        $expected = $versionParser->normalize(\sprintf(
            'dev-%s',
            \substr(
                $value,
                0,
                -4,
            ),
        ));

        self::assertSame($value, $version->toString());
        self::assertSame($expected, $version->toNormalizedVersion()->toString());
    }

    public function testWithoutPrefixReturnsVersionWithoutPrefixWhenVersionHasPrefix(): void
    {
        $version = Composer\Version::fromString('V4.0');

        $mutated = $version->withoutPrefix();

        self::assertNotSame($version, $mutated);
        self::assertEquals(Composer\Version::fromString('4.0'), $mutated);
    }

    public function testWithoutPrefixReturnsSameVersionWhenVersionHasNoPrefix(): void
    {
        $version = Composer\Version::fromString('4.0');

        self::assertSame($version, $version->withoutPrefix());
    }

    public function testWithoutPrefixReturnsVersionWithEqualNormalizedVersion(): void
    {
        $version = Composer\Version::fromString('v4.0');

        $mutated = $version->withoutPrefix();

        self::assertTrue($mutated->toNormalizedVersion()->equals($version->toNormalizedVersion()));
    }
}
