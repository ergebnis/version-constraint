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
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidNumericVersion
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidVersion
 * @uses \Ergebnis\VersionConstraint\Composer\NormalizedVersion
 * @uses \Ergebnis\VersionConstraint\Composer\NumericVersion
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

    /**
     * @dataProvider provideValueThatIsNumeric
     */
    public function testFromStringReturnsVersionThatIsNumericWhenValueIsNumeric(string $value): void
    {
        $version = Composer\Version::fromString($value);

        self::assertTrue($version->isNumeric());
        self::assertFalse($version->isDate());
        self::assertFalse($version->isNumericBranch());
        self::assertFalse($version->isNamedBranch());
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsNumeric(): iterable
    {
        $values = [
            'build-metadata' => '1.2.3+build',
            'date-with-dots-and-major-with-four-digits' => '2023.12.31',
            'major' => '1',
            'major-minor-patch' => '1.2.3',
            'major-minor-patch-extra' => '1.2.3.4',
            'prefix' => 'v1.2',
            'stability-beta-and-number' => '1.2-beta1',
            'stability-dev' => '1.2-dev',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideValueThatIsDate
     */
    public function testFromStringReturnsVersionThatIsDateWhenValueIsDate(string $value): void
    {
        $version = Composer\Version::fromString($value);

        self::assertFalse($version->isNumeric());
        self::assertTrue($version->isDate());
        self::assertFalse($version->isNumericBranch());
        self::assertFalse($version->isNamedBranch());
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsDate(): iterable
    {
        $values = [
            'date-and-time-with-colons' => '2010-01-02:10:11',
            'date-and-time-with-five-parts' => '2010.01.02.10.11',
            'date-with-dashes' => '2010-01-02',
            'date-without-separators' => '20100102',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideValueThatIsNumericBranch
     */
    public function testFromStringReturnsVersionThatIsNumericBranchWhenValueIsNumericBranch(string $value): void
    {
        $version = Composer\Version::fromString($value);

        self::assertFalse($version->isNumeric());
        self::assertFalse($version->isDate());
        self::assertTrue($version->isNumericBranch());
        self::assertFalse($version->isNamedBranch());
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsNumericBranch(): iterable
    {
        $values = [
            'major-asterisk-dev' => '2.*-dev',
            'major-minor-patch-x-dev' => '2.0.3.x-dev',
            'major-whitespace-dev' => '1 -dev',
            'major-x-dev' => '1.x-dev',
            'major-x-separator-none-dev' => '2.xdev',
            'major-x-x-dev' => '1.x.x-dev',
            'prefix-major-x-dev' => 'v2.x-dev',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideValueThatIsNamedBranch
     */
    public function testFromStringReturnsVersionThatIsNamedBranchWhenValueIsNamedBranch(string $value): void
    {
        $version = Composer\Version::fromString($value);

        self::assertFalse($version->isNumeric());
        self::assertFalse($version->isDate());
        self::assertFalse($version->isNumericBranch());
        self::assertTrue($version->isNamedBranch());
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsNamedBranch(): iterable
    {
        $values = [
            'default' => 'default',
            'dev-prefix' => 'dev-main',
            'dev-prefix-and-build-metadata' => 'dev-main+build',
            'dev-prefix-numeric-name' => 'dev-1.x',
            'dev-prefix-upper-case' => 'DEV-main',
            'dev-suffix' => 'main-dev',
            'dev-suffix-with-slash' => 'feature/foo-dev',
            'master' => 'master',
            'trunk' => 'trunk',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideValueThatIsNotNumeric
     */
    public function testToNumericVersionThrowsInvalidNumericVersionWhenVersionIsNotNumeric(string $value): void
    {
        $version = Composer\Version::fromString($value);

        $this->expectException(Composer\InvalidNumericVersion::class);

        $version->toNumericVersion();
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsNotNumeric(): iterable
    {
        $values = [
            'date-and-time-with-colons' => '2010-01-02:10:11',
            'date-and-time-with-five-parts' => '2010.01.02.10.11',
            'date-with-dashes' => '2010-01-02',
            'date-without-separators' => '20100102',
            'default' => 'default',
            'dev-prefix' => 'dev-main',
            'dev-prefix-and-build-metadata' => 'dev-main+build',
            'dev-prefix-numeric-name' => 'dev-1.x',
            'dev-prefix-upper-case' => 'DEV-main',
            'dev-suffix' => 'main-dev',
            'dev-suffix-with-slash' => 'feature/foo-dev',
            'major-asterisk-dev' => '2.*-dev',
            'major-minor-patch-x-dev' => '2.0.3.x-dev',
            'major-whitespace-dev' => '1 -dev',
            'major-x-dev' => '1.x-dev',
            'major-x-separator-none-dev' => '2.xdev',
            'major-x-x-dev' => '1.x.x-dev',
            'master' => 'master',
            'prefix-major-x-dev' => 'v2.x-dev',
            'trunk' => 'trunk',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideValueThatIsNumeric
     */
    public function testToNumericVersionReturnsNumericVersionWhenVersionIsNumeric(string $value): void
    {
        $version = Composer\Version::fromString($value);

        self::assertEquals(Composer\NumericVersion::fromString($value), $version->toNumericVersion());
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
