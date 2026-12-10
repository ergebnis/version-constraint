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
 * @covers \Ergebnis\VersionConstraint\Composer\PreferSimplerAndConstraint
 *
 * @uses \Ergebnis\VersionConstraint\Composer\AndConstraint
 */
final class PreferSimplerAndConstraintTest extends Framework\TestCase
{
    public function testPreferredReturnsAndConstraintWhenOnlyOneAndConstraintIsPassed(): void
    {
        $andConstraint = Composer\AndConstraint::fromString('>=1.0 <2.0');

        $andConstraintPreference = new Composer\PreferSimplerAndConstraint();

        self::assertSame($andConstraint, $andConstraintPreference->preferred($andConstraint));
    }

    /**
     * @dataProvider provideValuesAndIndexOfExpectedValue
     *
     * @param list<string> $values
     */
    public function testPreferredReturnsSimplestAndConstraint(
        array $values,
        int $indexOfExpectedValue
    ): void {
        $andConstraints = \array_map(static function (string $value): Composer\AndConstraint {
            return Composer\AndConstraint::fromString($value);
        }, $values);

        $andConstraintPreference = new Composer\PreferSimplerAndConstraint();

        self::assertSame($andConstraints[$indexOfExpectedValue], $andConstraintPreference->preferred(...$andConstraints));
    }

    /**
     * @return \Generator<string, array{0: list<string>, 1: int}>
     */
    public static function provideValuesAndIndexOfExpectedValue(): iterable
    {
        $values = [
            'fewer-single-version-constraints-and-longer' => [
                [
                    '>=1 <2',
                    '1.0.0 - 1.9.0',
                ],
                1,
            ],
            'fewer-single-version-constraints-first' => [
                [
                    '^1.0',
                    '>=1.0 <2.0',
                ],
                0,
            ],
            'fewer-single-version-constraints-last' => [
                [
                    '>=1.0 <2.0',
                    '^1.0',
                ],
                1,
            ],
            'same-number-of-single-version-constraints-and-same-length' => [
                [
                    '~1.0',
                    '^1.0',
                ],
                0,
            ],
            'same-number-of-single-version-constraints-and-shorter-last' => [
                [
                    '^1.0.0',
                    '^1.0',
                ],
                1,
            ],
            'simplest-in-the-middle' => [
                [
                    '^1.0.0',
                    '^1.0',
                    '>=1.0 <2.0',
                    '~1.0',
                ],
                1,
            ],
        ];

        foreach ($values as $key => [$andConstraintValues, $indexOfExpectedValue]) {
            yield $key => [
                $andConstraintValues,
                $indexOfExpectedValue,
            ];
        }
    }
}
