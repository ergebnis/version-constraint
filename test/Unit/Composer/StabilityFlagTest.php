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
 * @covers \Ergebnis\VersionConstraint\Composer\StabilityFlag
 *
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidStabilityFlag
 * @uses \Ergebnis\VersionConstraint\Composer\Pattern
 */
final class StabilityFlagTest extends Framework\TestCase
{
    /**
     * @dataProvider provideValueThatIsNotAStabilityFlag
     */
    public function testFromStringThrowsInvalidStabilityFlagWhenValueIsNotAStabilityFlag(string $value): void
    {
        $this->expectException(Composer\InvalidStabilityFlag::class);

        Composer\StabilityFlag::fromString($value);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsNotAStabilityFlag(): iterable
    {
        $values = [
            'a' => 'a',
            'at-dev' => '@dev',
            'b' => 'b',
            'devdev' => 'devdev',
            'empty' => '',
            'patch' => 'patch',
            'with-leading-space' => ' dev',
            'with-trailing-space' => 'dev ',
            'xdev' => 'xdev',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideValueThatIsAStabilityFlag
     */
    public function testFromStringReturnsStabilityFlagWhenValueIsAStabilityFlag(string $value): void
    {
        $separator = Composer\StabilityFlag::fromString($value);

        self::assertSame($value, $separator->toString());
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsAStabilityFlag(): iterable
    {
        $values = [
            'alpha' => 'alpha',
            'beta' => 'beta',
            'dev' => 'dev',
            'lowercase-rc' => 'rc',
            'rc' => 'RC',
            'stable' => 'stable',
            'uppercase-beta' => 'BETA',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }
}
