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
 * @covers \Ergebnis\VersionConstraint\Composer\Comparison
 *
 * @uses \Ergebnis\VersionConstraint\Composer\ComparisonOperator
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidVersion
 * @uses \Ergebnis\VersionConstraint\Composer\Pattern
 * @uses \Ergebnis\VersionConstraint\Composer\Version
 */
final class ComparisonTest extends Framework\TestCase
{
    /**
     * @dataProvider provideValueThatIsNotAComparison
     */
    public function testFromStringThrowsInvalidVersionWhenValueIsNotAComparison(string $value): void
    {
        $this->expectException(Composer\InvalidVersion::class);

        Composer\Comparison::fromString($value);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsNotAComparison(): iterable
    {
        $values = [
            'branch-with-dev-suffix-and-inline-alias-after-whitespace' => '>= foo-dev as 1.0',
            'branch-with-dev-suffix-and-inline-alias-with-dev-suffix-after-whitespace' => '>= foo-dev as bar-dev',
            'branch-with-dev-suffix-and-trailing-tab' => "foo-dev\t",
            'comma' => 'dev-a,^1.0',
            'commit-reference' => 'dev-main#abc123',
            'empty' => '',
            'inline-alias' => '1.0 as 1.0',
            'operator-only' => '>=',
            'operator-with-whitespace-only' => '>= ',
            'pipe' => 'dev-a|^1.0',
            'stability-flag' => '1.0@dev',
            'whitespace' => 'dev-a ^1.0',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideValueOperatorAndVersion
     */
    public function testFromStringReturnsComparisonWhenValueIsAComparison(
        string $value,
        Composer\ComparisonOperator $operator,
        Composer\Version $version
    ): void {
        $comparison = Composer\Comparison::fromString($value);

        self::assertSame($value, $comparison->toString());
        self::assertEquals($operator, $comparison->operator());
        self::assertEquals($version, $comparison->version());
    }

    /**
     * @return \Generator<string, array{0: string, 1: Composer\ComparisonOperator, 2: Composer\Version}>
     */
    public static function provideValueOperatorAndVersion(): iterable
    {
        $values = [
            'branch-with-dev-prefix-named-dev-and-trailing-tab' => [
                ">=dev-dev\t",
                Composer\ComparisonOperator::fromString('>='),
                Composer\Version::fromString('dev-dev'),
            ],
            'branch-with-dev-suffix' => [
                'foo-dev',
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('foo-dev'),
            ],
            'equal' => [
                '=1.0',
                Composer\ComparisonOperator::fromString('='),
                Composer\Version::fromString('1.0'),
            ],
            'equal-equal' => [
                '==1.0',
                Composer\ComparisonOperator::fromString('=='),
                Composer\Version::fromString('1.0'),
            ],
            'greater-than' => [
                '>1.0',
                Composer\ComparisonOperator::fromString('>'),
                Composer\Version::fromString('1.0'),
            ],
            'greater-than-or-equal-with-whitespace' => [
                ">= \t1.0",
                Composer\ComparisonOperator::fromString('>='),
                Composer\Version::fromString('1.0'),
            ],
            'less-than' => [
                '<1.0',
                Composer\ComparisonOperator::fromString('<'),
                Composer\Version::fromString('1.0'),
            ],
            'less-than-greater-than' => [
                '<>1.0',
                Composer\ComparisonOperator::fromString('<>'),
                Composer\Version::fromString('1.0'),
            ],
            'less-than-or-equal' => [
                '<=1.0',
                Composer\ComparisonOperator::fromString('<='),
                Composer\Version::fromString('1.0'),
            ],
            'not-equal' => [
                '!=1.0',
                Composer\ComparisonOperator::fromString('!='),
                Composer\Version::fromString('1.0'),
            ],
            'with-inline-alias-after-whitespace' => [
                '>= 1.0 as 2.0',
                Composer\ComparisonOperator::fromString('>='),
                Composer\Version::fromString('1.0'),
            ],
            'with-stability-flag-after-whitespace' => [
                '>= 1.0@dev',
                Composer\ComparisonOperator::fromString('>='),
                Composer\Version::fromString('1.0'),
            ],
            'with-trailing-new-line-and-text' => [
                ">=1.0\nfoo",
                Composer\ComparisonOperator::fromString('>='),
                Composer\Version::fromString('1.0'),
            ],
            'with-trailing-tab' => [
                ">=1.0\t",
                Composer\ComparisonOperator::fromString('>='),
                Composer\Version::fromString('1.0'),
            ],
            'without-operator' => [
                '1.0',
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('1.0'),
            ],
            'without-operator-with-leading-tab' => [
                "\t1.0",
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('1.0'),
            ],
            'without-operator-with-leading-whitespace' => [
                ' 1.0',
                Composer\ComparisonOperator::fromString(''),
                Composer\Version::fromString('1.0'),
            ],
        ];

        foreach ($values as $key => [$value, $operator, $version]) {
            yield $key => [
                $value,
                $operator,
                $version,
            ];
        }
    }

    public function testWithVersionThrowsInvalidVersionWhenValueWithVersionIsNotRecognizedByComposer(): void
    {
        $comparison = Composer\Comparison::fromString('>= 1.0@dev');

        $version = Composer\Version::fromString('main-dev');

        $this->expectException(Composer\InvalidVersion::class);

        $comparison->withVersion($version);
    }

    public function testWithVersionReturnsComparisonWithVersion(): void
    {
        $comparison = Composer\Comparison::fromString(">= \tv1.0@dev");

        $version = Composer\Version::fromString('1.0');

        $mutated = $comparison->withVersion($version);

        self::assertNotSame($comparison, $mutated);
        self::assertEquals(Composer\Comparison::fromString(">= \t1.0@dev"), $mutated);
    }

    public function testToStringWithVersionReturnsValueWithVersion(): void
    {
        $comparison = Composer\Comparison::fromString(">= \tv1.0@dev");

        self::assertSame(">= \t1.0@dev", $comparison->toStringWithVersion(Composer\Version::fromString('1.0')));
    }
}
