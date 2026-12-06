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
 * @covers \Ergebnis\VersionConstraint\Composer\InlineAlias
 *
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidInlineAlias
 */
final class InlineAliasTest extends Framework\TestCase
{
    /**
     * @dataProvider provideValueThatIsNotAnInlineAlias
     */
    public function testFromStringThrowsInvalidInlineAliasWhenValueIsNotAnInlineAlias(string $value): void
    {
        $this->expectException(Composer\InvalidInlineAlias::class);

        Composer\InlineAlias::fromString($value);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsNotAnInlineAlias(): iterable
    {
        $values = [
            'empty' => '',
            'space' => ' ',
            'with-comma' => '1.0,2.0',
            'with-inner-space' => '1.0 2.0',
            'with-leading-space' => ' 1.0',
            'with-trailing-space' => '1.0 ',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideValueThatIsAnInlineAlias
     */
    public function testFromStringReturnsInlineAliasWhenValueIsAnInlineAlias(string $value): void
    {
        $separator = Composer\InlineAlias::fromString($value);

        self::assertSame($value, $separator->toString());
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsAnInlineAlias(): iterable
    {
        $values = [
            'major-minor-patch' => '4.1.0',
            'version' => '1.0.x-dev',
            'word' => 'foo',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }
}
