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
 * @covers \Ergebnis\VersionConstraint\Composer\OrConstraint
 *
 * @uses \Ergebnis\VersionConstraint\Composer\AndConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\AndSeparator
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
 * @uses \Ergebnis\VersionConstraint\Composer\InlineAlias
 * @uses \Ergebnis\VersionConstraint\Composer\InlineAliasSeparator
 * @uses \Ergebnis\VersionConstraint\Composer\InlineAliasVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidAndConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidOrConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\LessThanOrEqualVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\LessThanVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\NotEqualVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\OrConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\OrSeparator
 * @uses \Ergebnis\VersionConstraint\Composer\SingleVersionConstraintParser
 * @uses \Ergebnis\VersionConstraint\Composer\StabilityFlag
 * @uses \Ergebnis\VersionConstraint\Composer\StabilityFlagVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\TildeVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\Version
 * @uses \Ergebnis\VersionConstraint\Composer\WildcardVersionRange
 */
final class OrConstraintTest extends Framework\TestCase
{
    /**
     * @dataProvider provideValueThatIsNotAnOrConstraint
     */
    public function testFromStringThrowsInvalidOrConstraintWhenValueIsNotAnOrConstraint(string $value): void
    {
        $this->expectException(Composer\InvalidOrConstraint::class);

        Composer\OrConstraint::fromString($value);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsNotAnOrConstraint(): iterable
    {
        $values = [
            'invalid-and-constraint' => '^1.0 || foo',
            'leading' => ' ^1.0 || ^2.0',
            'trailing' => '^1.0 || ^2.0 ',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    public function testFromStringReturnsOrConstraintWithAndConstraintsAndSeparators(): void
    {
        $orConstraint = Composer\OrConstraint::fromString('>=1.0 <1.5 || ^2.0|^3.0');

        $andConstraints = \array_map(static function (Composer\AndConstraint $andConstraint): string {
            return $andConstraint->toString();
        }, $orConstraint->andConstraints());

        $expectedAndConstraints = [
            '>=1.0 <1.5',
            '^2.0',
            '^3.0',
        ];

        $expectedSeparators = [
            Composer\OrSeparator::fromString(' || '),
            Composer\OrSeparator::fromString('|'),
        ];

        self::assertSame('>=1.0 <1.5 || ^2.0|^3.0', $orConstraint->toString());
        self::assertSame($expectedAndConstraints, $andConstraints);
        self::assertEquals($expectedSeparators, $orConstraint->separators());
    }
}
