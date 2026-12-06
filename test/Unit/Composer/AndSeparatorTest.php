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
 * @covers \Ergebnis\VersionConstraint\Composer\AndSeparator
 *
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidAndSeparator
 */
final class AndSeparatorTest extends Framework\TestCase
{
    /**
     * @dataProvider provideValueThatIsNotAnAndSeparator
     */
    public function testFromStringThrowsInvalidAndSeparatorWhenValueIsNotAnAndSeparator(string $value): void
    {
        $this->expectException(Composer\InvalidAndSeparator::class);

        Composer\AndSeparator::fromString($value);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsNotAnAndSeparator(): iterable
    {
        $values = [
            'caret' => ' ^3 ',
            'comma-comma' => ',,',
            'comma-with-leading-word' => 'x,',
            'comma-with-trailing-word' => ',x',
            'empty' => '',
            'hyphen' => ' - ',
            'pipe' => '|',
            'pipe-pipe' => ' || ',
            'word' => ' x ',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideValueThatIsAnAndSeparator
     */
    public function testFromStringReturnsAndSeparatorWhenValueIsAnAndSeparator(string $value): void
    {
        $separator = Composer\AndSeparator::fromString($value);

        self::assertSame($value, $separator->toString());
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsAnAndSeparator(): iterable
    {
        $values = [
            'comma' => ',',
            'comma-with-leading-space' => ' ,',
            'comma-with-spaces' => ' , ',
            'comma-with-trailing-space' => ', ',
            'space' => ' ',
            'spaces' => '   ',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }
}
