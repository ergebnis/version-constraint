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
            Composer\AndSeparator::fromString(', '),
            Composer\AndSeparator::fromString(' '),
            Composer\AndSeparator::fromString(' '),
        ];

        self::assertSame('>= 1.0, <1.5 !=1.2 1.0 - 2.0', $andConstraint->toString());
        self::assertSame($expectedSingleVersionConstraints, $singleVersionConstraints);
        self::assertEquals($expectedSeparators, $andConstraint->separators());
    }

    public function testMostSpecificVersionConstraintReturnsAndConstraintWhenAndConstraintHasMultipleSingleVersionConstraints(): void
    {
        $andConstraint = Composer\AndConstraint::fromString('>=1.0 <2.0');

        self::assertSame($andConstraint, $andConstraint->mostSpecificVersionConstraint());
    }

    public function testMostSpecificVersionConstraintReturnsSingleVersionConstraintWhenAndConstraintHasOneSingleVersionConstraint(): void
    {
        $andConstraint = Composer\AndConstraint::fromString('^1.0');

        self::assertEquals(Composer\CaretVersionRange::fromString('^1.0'), $andConstraint->mostSpecificVersionConstraint());
    }

    public function testWithSeparatorReturnsAndConstraintWithSeparatorAtEveryPosition(): void
    {
        $andConstraint = Composer\AndConstraint::fromString('>=4.0 <4.5,!=4.2');

        $andSeparator = Composer\AndSeparator::fromString(', ');

        $mutated = $andConstraint->withSeparator($andSeparator);

        self::assertNotSame($andConstraint, $mutated);
        self::assertEquals(Composer\AndConstraint::fromString('>=4.0, <4.5, !=4.2'), $mutated);
    }

    public function testWithSeparatorReturnsAndConstraintWhenAndConstraintHasOneSingleVersionConstraint(): void
    {
        $andConstraint = Composer\AndConstraint::fromString('^4.0');

        $andSeparator = Composer\AndSeparator::fromString(', ');

        $mutated = $andConstraint->withSeparator($andSeparator);

        self::assertNotSame($andConstraint, $mutated);
        self::assertEquals(Composer\AndConstraint::fromString('^4.0'), $mutated);
    }

    public function testWithSeparatorReturnsAndConstraintWithEqualIntervals(): void
    {
        $andConstraint = Composer\AndConstraint::fromString('>=4.0, <5.0 !=4.5');

        $separator = Composer\AndSeparator::fromString(' ');

        $mutated = $andConstraint->withSeparator($separator);

        self::assertTrue($mutated->intervals()->equals($andConstraint->intervals()));
    }

    public function testWithSingleVersionConstraintsThrowsInvalidAndConstraintWhenSingleVersionConstraintsAreMissing(): void
    {
        $andConstraint = Composer\AndConstraint::fromString('^2.0');

        $this->expectException(Composer\InvalidAndConstraint::class);
        $this->expectExceptionMessage('An and-constraint requires at least one single version constraint.');

        $andConstraint->withSingleVersionConstraints();
    }

    public function testWithSingleVersionConstraintsThrowsInvalidAndConstraintWhenPrintedValueHasDifferentStructure(): void
    {
        $andConstraint = Composer\AndConstraint::fromString('^2.0');

        $this->expectException(Composer\InvalidAndConstraint::class);

        $andConstraint->withSingleVersionConstraints(
            Composer\CaretVersionRange::fromString('^2.0'),
            Composer\CommitReferenceVersionConstraint::fromString('dev-main#abc,^1.0'),
            Composer\TildeVersionRange::fromString('~1.0'),
        );
    }

    public function testWithSingleVersionConstraintsReturnsAndConstraintWithDefaultSeparatorWhenSingleVersionConstraintsAreAdded(): void
    {
        $andConstraint = Composer\AndConstraint::fromString('>=4.0');

        $singleVersionConstraintOne = Composer\GreaterThanOrEqualVersionRange::fromString('>=4.0');
        $singleVersionConstraintTwo = Composer\LessThanVersionRange::fromString('<5.0');

        $mutated = $andConstraint->withSingleVersionConstraints(
            $singleVersionConstraintOne,
            $singleVersionConstraintTwo,
        );

        self::assertNotSame($andConstraint, $mutated);
        self::assertEquals(Composer\AndConstraint::fromString('>=4.0 <5.0'), $mutated);
    }

    public function testWithSingleVersionConstraintsReturnsAndConstraintWithSeparatorsByPositionAndDefaultSeparatorWhenSingleVersionConstraintsAreAdded(): void
    {
        $andConstraint = Composer\AndConstraint::fromString('>=1.0,<2.0');

        $singleVersionConstraintOne = Composer\GreaterThanOrEqualVersionRange::fromString('>=1.0');
        $singleVersionConstraintTwo = Composer\LessThanVersionRange::fromString('<2.0');
        $singleVersionConstraintThree = Composer\NotEqualVersionConstraint::fromString('!=1.5');

        $mutated = $andConstraint->withSingleVersionConstraints(
            $singleVersionConstraintOne,
            $singleVersionConstraintTwo,
            $singleVersionConstraintThree,
        );

        self::assertNotSame($andConstraint, $mutated);
        self::assertEquals(Composer\AndConstraint::fromString('>=1.0,<2.0 !=1.5'), $mutated);
    }

    public function testWithSingleVersionConstraintsReturnsAndConstraintWithDifferentIntervalsWhenSingleVersionConstraintsCoverDifferentVersions(): void
    {
        $andConstraint = Composer\AndConstraint::fromString('>=1.0 <2.0');

        $mutated = $andConstraint->withSingleVersionConstraints(Composer\GreaterThanOrEqualVersionRange::fromString('>=1.0'));

        self::assertFalse($mutated->intervals()->equals($andConstraint->intervals()));
    }

    public function testWithSingleVersionConstraintsReturnsAndConstraintWithEqualIntervalsWhenSingleVersionConstraintsCoverSameVersions(): void
    {
        $andConstraint = Composer\AndConstraint::fromString('>=1.0 <2.0');

        $mutated = $andConstraint->withSingleVersionConstraints(
            Composer\LessThanVersionRange::fromString('<2.0'),
            Composer\GreaterThanOrEqualVersionRange::fromString('>=1.0'),
        );

        self::assertTrue($mutated->intervals()->equals($andConstraint->intervals()));
    }
}
