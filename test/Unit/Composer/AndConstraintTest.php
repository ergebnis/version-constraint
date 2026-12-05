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
 * @covers \Ergebnis\VersionConstraint\Composer\AndConstraint
 *
 * @uses \Ergebnis\VersionConstraint\Composer\AndConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\AnyVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\CaretVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\CommitReferenceVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\Comparison
 * @uses \Ergebnis\VersionConstraint\Composer\ExactVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\GreaterThanOrEqualVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\GreaterThanVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\HyphenatedVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\InlineAliasVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidAndConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidOrConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidSeparator
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidSeparatorCount
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\LessThanOrEqualVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\LessThanVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\NotEqualVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\OrConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\SingleVersionConstraintParser
 * @uses \Ergebnis\VersionConstraint\Composer\StabilityFlagVersionConstraint
 * @uses \Ergebnis\VersionConstraint\Composer\TildeVersionRange
 * @uses \Ergebnis\VersionConstraint\Composer\Version
 * @uses \Ergebnis\VersionConstraint\Composer\WildcardVersionRange
 */
final class AndConstraintTest extends Framework\TestCase
{
    /**
     * @dataProvider provideValueThatIsNotAnAndConstraint
     */
    public function testFromStringThrowsInvalidAndConstraintWhenValueIsNotAnAndConstraint(string $value): void
    {
        $this->expectException(Composer\InvalidAndConstraint::class);

        Composer\AndConstraint::fromString($value);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsNotAnAndConstraint(): iterable
    {
        $values = [
            'invalid-single-version-constraint' => '>=1.0 foo',
            'leading-whitespace' => ' >=1.0 <2.0',
            'or-constraint' => '^1.0 || ^2.0',
            'trailing-whitespace' => '>=1.0 <2.0 ',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    public function testFromStringReturnsAndConstraintWithSingleVersionConstraintsAndSeparators(): void
    {
        $andConstraint = Composer\AndConstraint::fromString('>= 1.0, <1.5 !=1.2 1.0 - 2.0');

        $singleVersionConstraints = \array_map(static function (Composer\SingleVersionConstraint $singleVersionConstraint): string {
            return $singleVersionConstraint->toString();
        }, $andConstraint->singleVersionConstraints());

        $expectedSingleVersionConstraints = [
            '>= 1.0',
            '<1.5',
            '!=1.2',
            '1.0 - 2.0',
        ];

        $expectedSeparators = [
            ', ',
            ' ',
            ' ',
        ];

        self::assertSame('>= 1.0, <1.5 !=1.2 1.0 - 2.0', $andConstraint->toString());
        self::assertSame($expectedSingleVersionConstraints, $singleVersionConstraints);
        self::assertSame($expectedSeparators, $andConstraint->separators());
    }

    /**
     * @dataProvider provideSeparatorThatIsNotAnAndSeparator
     */
    public function testWithSeparatorsThrowsInvalidSeparatorWhenSeparatorIsNotAnAndSeparator(string $separator): void
    {
        $andConstraint = Composer\AndConstraint::fromString('>=1 <2');

        $this->expectException(Composer\InvalidSeparator::class);

        $andConstraint->withSeparators($separator);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideSeparatorThatIsNotAnAndSeparator(): iterable
    {
        $values = [
            'separator-0' => ' || ',
            'separator-1' => ' x ',
            'separator-2' => ' ^3 ',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    public function testWithSeparatorsThrowsInvalidSeparatorCountWhenNumberOfSeparatorsDoesNotMatchNumberOfOperands(): void
    {
        $andConstraint = Composer\AndConstraint::fromString('>=1 <2');

        $this->expectException(Composer\InvalidSeparatorCount::class);

        $andConstraint->withSeparators(
            ',',
            ',',
        );
    }

    public function testWithSeparatorsReturnsAndConstraintWithSeparators(): void
    {
        $andConstraint = Composer\AndConstraint::fromString('>=4.0 <4.5 !=4.2')->withSeparators(
            ',',
            ', ',
        );

        self::assertSame('>=4.0,<4.5, !=4.2', $andConstraint->toString());
    }

    public function testWithSingleVersionConstraintsThrowsInvalidAndConstraintWhenPrintedValueHasDifferentStructure(): void
    {
        $andConstraint = Composer\AndConstraint::fromString('^2.0');

        $this->expectException(Composer\InvalidAndConstraint::class);

        $andConstraint->withSingleVersionConstraints(
            Composer\CaretVersionRange::fromString('^2.0'),
            Composer\CommitReferenceVersionConstraint::fromString('dev-main#abc ^1.0'),
            Composer\TildeVersionRange::fromString('~1.0'),
        );
    }

    public function testWithSingleVersionConstraintsReturnsAndConstraintWithDefaultSeparatorWhenSingleVersionConstraintsAreAdded(): void
    {
        $andConstraint = Composer\AndConstraint::fromString('>=4.0')->withSingleVersionConstraints(
            Composer\GreaterThanOrEqualVersionRange::fromString('>=4.0'),
            Composer\LessThanVersionRange::fromString('<5.0'),
        );

        self::assertSame('>=4.0 <5.0', $andConstraint->toString());
    }

    public function testWithSingleVersionConstraintsReturnsAndConstraintWithSeparatorsByPositionAndDefaultSeparatorWhenSingleVersionConstraintsAreAdded(): void
    {
        $andConstraint = Composer\AndConstraint::fromString('>=1.0,<2.0')->withSingleVersionConstraints(
            Composer\GreaterThanOrEqualVersionRange::fromString('>=1.0'),
            Composer\LessThanVersionRange::fromString('<2.0'),
            Composer\NotEqualVersionConstraint::fromString('!=1.5'),
        );

        self::assertSame('>=1.0,<2.0 !=1.5', $andConstraint->toString());
    }
}
