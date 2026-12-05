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
     * @dataProvider \Ergebnis\VersionConstraint\Test\DataProvider\Composer\ExactVersionConstraintProvider::valid
     */
    public function testFromStringReturnsExactVersionConstraintWhenValueIsRecognizedByComposer(string $value): void
    {
        $versionConstraint = Composer\ExactVersionConstraint::fromString($value);

        self::assertSame($value, $versionConstraint->toString());

        $expectedVersion = Composer\Version::fromString((string) \preg_replace(
            '{^(<>|!=|>=?|<=?|==?)?\s*| +as +\S+$|@\w+$}',
            '',
            $value,
        ));

        self::assertEquals($expectedVersion, $versionConstraint->version());

        $expectedOperator = (string) \preg_replace(
            '{^(<>|!=|>=?|<=?|==?)?.*$}s',
            '$1',
            $value,
        );

        self::assertSame($expectedOperator, $versionConstraint->operator());
    }

    public function testWithVersionReturnsExactVersionConstraintWithVersion(): void
    {
        $versionConstraint = Composer\ExactVersionConstraint::fromString('== v4.0@dev')->withVersion(Composer\Version::fromString('4.0'));

        self::assertSame('== 4.0@dev', $versionConstraint->toString());
    }

    public function testWithVersionReturnsExactVersionConstraintWithBranchWithDevPrefix(): void
    {
        $versionConstraint = Composer\ExactVersionConstraint::fromString('main-dev')->withVersion(Composer\Version::fromString('dev-main'));

        self::assertSame('dev-main', $versionConstraint->toString());
    }
}
