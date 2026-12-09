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
 * @covers \Ergebnis\VersionConstraint\Composer\Stability
 *
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidStability
 */
final class StabilityTest extends Framework\TestCase
{
    /**
     * @dataProvider provideValueThatIsNotAStability
     */
    public function testFromStringThrowsInvalidStabilityWhenValueIsNotAStability(string $value): void
    {
        $this->expectException(Composer\InvalidStability::class);

        Composer\Stability::fromString($value);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsNotAStability(): iterable
    {
        $values = [
            'a' => 'a',
            'at-dev' => '@dev',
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
     * @dataProvider provideValueAndExpectedValue
     */
    public function testFromStringReturnsStabilityWhenValueIsAStability(
        string $value,
        string $expectedValue
    ): void {
        $stability = Composer\Stability::fromString($value);

        self::assertSame($expectedValue, $stability->toString());
    }

    /**
     * @return \Generator<string, array{0: string, 1: string}>
     */
    public static function provideValueAndExpectedValue(): iterable
    {
        $values = [
            'alpha' => [
                'alpha',
                'alpha',
            ],
            'beta' => [
                'beta',
                'beta',
            ],
            'dev' => [
                'dev',
                'dev',
            ],
            'lowercase-rc' => [
                'rc',
                'RC',
            ],
            'mixed-case-dev' => [
                'Dev',
                'dev',
            ],
            'rc' => [
                'RC',
                'RC',
            ],
            'stable' => [
                'stable',
                'stable',
            ],
            'uppercase-beta' => [
                'BETA',
                'beta',
            ],
        ];

        foreach ($values as $key => [$value, $expectedValue]) {
            yield $key => [
                $value,
                $expectedValue,
            ];
        }
    }

    public function testStableReturnsStability(): void
    {
        $stability = Composer\Stability::stable();

        self::assertSame('stable', $stability->toString());
    }

    public function testRcReturnsStability(): void
    {
        $stability = Composer\Stability::rc();

        self::assertSame('RC', $stability->toString());
    }

    public function testBetaReturnsStability(): void
    {
        $stability = Composer\Stability::beta();

        self::assertSame('beta', $stability->toString());
    }

    public function testAlphaReturnsStability(): void
    {
        $stability = Composer\Stability::alpha();

        self::assertSame('alpha', $stability->toString());
    }

    public function testDevReturnsStability(): void
    {
        $stability = Composer\Stability::dev();

        self::assertSame('dev', $stability->toString());
    }

    public function testEqualsReturnsFalseWhenValueIsDifferent(): void
    {
        $one = Composer\Stability::fromString('beta');
        $two = Composer\Stability::fromString('dev');

        self::assertFalse($one->equals($two));
    }

    public function testEqualsReturnsTrueWhenValueIsSame(): void
    {
        $one = Composer\Stability::fromString('beta');
        $two = Composer\Stability::fromString('BETA');

        self::assertTrue($one->equals($two));
    }

    /**
     * @dataProvider provideMoreStableAndLessStable
     */
    public function testCompareReturnsMinusOneWhenStabilityIsMoreStableThanOther(
        string $moreStable,
        string $lessStable
    ): void {
        $one = Composer\Stability::fromString($moreStable);
        $two = Composer\Stability::fromString($lessStable);

        self::assertSame(-1, $one->compare($two));
    }

    /**
     * @dataProvider provideMoreStableAndLessStable
     */
    public function testCompareReturnsOneWhenStabilityIsLessStableThanOther(
        string $moreStable,
        string $lessStable
    ): void {
        $one = Composer\Stability::fromString($lessStable);
        $two = Composer\Stability::fromString($moreStable);

        self::assertSame(1, $one->compare($two));
    }

    /**
     * @return \Generator<string, array{0: string, 1: string}>
     */
    public static function provideMoreStableAndLessStable(): iterable
    {
        $stabilities = [
            'stable',
            'RC',
            'beta',
            'alpha',
            'dev',
        ];

        foreach ($stabilities as $index => $moreStable) {
            foreach (\array_slice($stabilities, $index + 1) as $lessStable) {
                $key = \sprintf(
                    '%s-and-%s',
                    \strtolower($moreStable),
                    $lessStable,
                );

                yield $key => [
                    $moreStable,
                    $lessStable,
                ];
            }
        }
    }

    public function testCompareReturnsZeroWhenStabilitiesAreEqual(): void
    {
        $one = Composer\Stability::fromString('rc');
        $two = Composer\Stability::fromString('RC');

        self::assertSame(0, $one->compare($two));
    }
}
