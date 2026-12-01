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
use Ergebnis\VersionConstraint\Test;
use PHPUnit\Framework;

/**
 * @covers \Ergebnis\VersionConstraint\Composer\Bound
 *
 * @uses \Ergebnis\VersionConstraint\Composer\NormalizedVersion
 */
final class BoundTest extends Framework\TestCase
{
    use Test\Util\Helper;

    /**
     * @dataProvider provideOperator
     */
    public function testCreateReturnsBound(string $operator): void
    {
        $version = Composer\NormalizedVersion::fromString(self::faker()->numerify('#.#.#.#'));

        $bound = Composer\Bound::create(
            $operator,
            $version,
        );

        self::assertSame($operator, $bound->operator());
        self::assertSame($version, $bound->version());
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideOperator(): iterable
    {
        $operators = [
            'greater-than' => '>',
            'greater-than-or-equal' => '>=',
            'less-than' => '<',
            'less-than-or-equal' => '<=',
        ];

        foreach ($operators as $key => $operator) {
            yield $key => [
                $operator,
            ];
        }
    }

    public function testZeroReturnsBound(): void
    {
        $bound = Composer\Bound::zero();

        self::assertSame('>=', $bound->operator());
        self::assertSame('0.0.0.0-dev', $bound->version()->toString());
    }

    public function testPositiveInfinityReturnsBound(): void
    {
        $bound = Composer\Bound::positiveInfinity();

        self::assertSame('<', $bound->operator());
        self::assertSame(\PHP_INT_MAX . '.0.0.0', $bound->version()->toString());
    }
}
