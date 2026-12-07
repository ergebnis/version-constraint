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
 * @covers \Ergebnis\VersionConstraint\Composer\BoundOperator
 *
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidBoundOperator
 */
final class BoundOperatorTest extends Framework\TestCase
{
    /**
     * @dataProvider provideValueThatIsNotABoundOperator
     */
    public function testFromStringThrowsInvalidBoundOperatorWhenValueIsNotABoundOperator(string $value): void
    {
        $this->expectException(Composer\InvalidBoundOperator::class);

        Composer\BoundOperator::fromString($value);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsNotABoundOperator(): iterable
    {
        $values = [
            'empty' => '',
            'equal' => '=',
            'equal-equal' => '==',
            'not-equal' => '!=',
            'not-equal-diamond' => '<>',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideValueThatIsABoundOperator
     */
    public function testFromStringReturnsBoundOperatorWhenValueIsABoundOperator(string $value): void
    {
        $boundOperator = Composer\BoundOperator::fromString($value);

        self::assertSame($value, $boundOperator->toString());
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsABoundOperator(): iterable
    {
        $values = [
            'greater-than' => '>',
            'greater-than-or-equal' => '>=',
            'less-than' => '<',
            'less-than-or-equal' => '<=',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    public function testEqualsReturnsFalseWhenValueIsDifferent(): void
    {
        $one = Composer\BoundOperator::fromString('<');
        $two = Composer\BoundOperator::fromString('>');

        self::assertFalse($one->equals($two));
    }

    public function testEqualsReturnsTrueWhenValueIsSame(): void
    {
        $one = Composer\BoundOperator::fromString('<');
        $two = Composer\BoundOperator::fromString('<');

        self::assertTrue($one->equals($two));
    }
}
