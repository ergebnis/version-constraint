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
 * @covers \Ergebnis\VersionConstraint\Composer\NormalizedVersion
 *
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidNormalizedVersion
 */
final class NormalizedVersionTest extends Framework\TestCase
{
    use Test\Util\Helper;

    /**
     * @dataProvider provideValueThatIsEmptyOrContainsWhitespace
     */
    public function testFromStringThrowsInvalidNormalizedVersionWhenValueIsEmptyOrContainsWhitespace(string $value): void
    {
        $this->expectException(Composer\InvalidNormalizedVersion::class);

        Composer\NormalizedVersion::fromString($value);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsEmptyOrContainsWhitespace(): iterable
    {
        $values = [
            'empty' => '',
            'leading-whitespace' => ' 1.0.0.0',
            'trailing-whitespace' => '1.0.0.0 ',
            'whitespace' => '1.0.0.0 2.0.0.0',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideValue
     */
    public function testFromStringReturnsNormalizedVersionWhenValueIsNotEmptyAndDoesNotContainWhitespace(string $value): void
    {
        $normalizedVersion = Composer\NormalizedVersion::fromString($value);

        self::assertSame($value, $normalizedVersion->toString());
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValue(): iterable
    {
        $values = [
            'branch' => 'dev-main',
            'numeric-branch' => '1.9999999.9999999.9999999-dev',
            'stability' => '1.2.0.0-beta1',
            'stable' => '1.2.0.0',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    public function testEqualsReturnsFalseWhenValueIsDifferent(): void
    {
        $faker = self::faker();

        $one = Composer\NormalizedVersion::fromString($faker->unique()->numerify('#.#.#.#'));
        $two = Composer\NormalizedVersion::fromString($faker->unique()->numerify('#.#.#.#'));

        self::assertFalse($one->equals($two));
    }

    public function testEqualsReturnsTrueWhenValueIsSame(): void
    {
        $value = self::faker()->numerify('#.#.#.#');

        $one = Composer\NormalizedVersion::fromString($value);
        $two = Composer\NormalizedVersion::fromString($value);

        self::assertTrue($one->equals($two));
    }

    /**
     * @dataProvider provideSmallerAndGreater
     */
    public function testCompareReturnsMinusOneWhenVersionIsSmallerThanOther(
        Composer\NormalizedVersion $smaller,
        Composer\NormalizedVersion $greater
    ): void {
        self::assertSame(-1, $smaller->compare($greater));
    }

    /**
     * @dataProvider provideSmallerAndGreater
     */
    public function testCompareReturnsOneWhenVersionIsGreaterThanOther(
        Composer\NormalizedVersion $smaller,
        Composer\NormalizedVersion $greater
    ): void {
        self::assertSame(1, $greater->compare($smaller));
    }

    /**
     * @return \Generator<string, array{0: Composer\NormalizedVersion, 1: Composer\NormalizedVersion}>
     */
    public static function provideSmallerAndGreater(): iterable
    {
        $values = [
            'dev-before-beta' => [
                Composer\NormalizedVersion::fromString('1.0.0.0-dev'),
                Composer\NormalizedVersion::fromString('1.0.0.0-beta1'),
            ],
            'major' => [
                Composer\NormalizedVersion::fromString('1.0.0.0'),
                Composer\NormalizedVersion::fromString('2.0.0.0'),
            ],
            'patch' => [
                Composer\NormalizedVersion::fromString('1.0.0.0'),
                Composer\NormalizedVersion::fromString('1.0.1.0'),
            ],
            'stability-before-stable' => [
                Composer\NormalizedVersion::fromString('1.0.0.0-beta1'),
                Composer\NormalizedVersion::fromString('1.0.0.0'),
            ],
        ];

        foreach ($values as $key => [$smaller, $greater]) {
            yield $key => [
                $smaller,
                $greater,
            ];
        }
    }

    public function testCompareReturnsZeroWhenVersionsAreEqual(): void
    {
        $one = Composer\NormalizedVersion::fromString('1.2.0.0-beta1');
        $two = Composer\NormalizedVersion::fromString('1.2.0.0-beta1');

        self::assertSame(0, $one->compare($two));
    }
}
