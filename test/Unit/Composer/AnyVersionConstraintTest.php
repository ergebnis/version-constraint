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
 * @covers \Ergebnis\VersionConstraint\Composer\AnyVersionConstraint
 *
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidAnyVersionConstraint
 */
final class AnyVersionConstraintTest extends Framework\TestCase
{
    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\AnyVersionConstraintProvider::invalid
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
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\TildeVersionRangeProvider::valid
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\WildcardVersionRangeProvider::valid
     */
    public function testFromStringThrowsInvalidAnyVersionConstraintWhenValueIsNotRecognizedByComposer(string $value): void
    {
        $this->expectException(Composer\InvalidAnyVersionConstraint::class);

        Composer\AnyVersionConstraint::fromString($value);
    }

    /**
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\AnyVersionConstraintProvider::valid
     */
    public function testFromStringReturnsAnyVersionConstraintWhenValueIsRecognizedByComposer(string $value): void
    {
        $versionConstraint = Composer\AnyVersionConstraint::fromString($value);

        self::assertSame($value, $versionConstraint->toString());
    }

    public function testImpliedReturnsAnyVersionConstraintThatPrintsAsEmptyString(): void
    {
        $versionConstraint = Composer\AnyVersionConstraint::implied();

        self::assertSame('', $versionConstraint->toString());
    }

    public function testWithAsterisksReturnsAnyVersionConstraintWithAsterisks(): void
    {
        $versionConstraint = Composer\AnyVersionConstraint::fromString('x.X');

        $mutated = $versionConstraint->withAsterisks();

        self::assertNotSame($versionConstraint, $mutated);
        self::assertEquals(Composer\AnyVersionConstraint::fromString('*.*'), $mutated);
    }

    public function testWithAsterisksReturnsAnyVersionConstraintWithEqualIntervals(): void
    {
        $versionConstraint = Composer\AnyVersionConstraint::fromString('x.X');

        $mutated = $versionConstraint->withAsterisks();

        self::assertTrue($mutated->intervals()->equals($versionConstraint->intervals()));
    }
}
