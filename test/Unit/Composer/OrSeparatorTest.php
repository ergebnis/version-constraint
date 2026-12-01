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
 * @covers \Ergebnis\VersionConstraint\Composer\OrSeparator
 *
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidOrSeparator
 */
final class OrSeparatorTest extends Framework\TestCase
{
    /**
     * @dataProvider provideValueThatIsNotAnOrSeparator
     */
    public function testFromStringThrowsInvalidOrSeparatorWhenValueIsNotAnOrSeparator(string $value): void
    {
        $this->expectException(Composer\InvalidOrSeparator::class);

        Composer\OrSeparator::fromString($value);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsNotAnOrSeparator(): iterable
    {
        $values = [
            'caret' => ' ^3 ',
            'comma' => ' , ',
            'empty' => '',
            'hyphen' => ' - ',
            'pipe-pipe-pipe' => '|||',
            'pipe-with-leading-word' => 'x|',
            'pipe-with-trailing-word' => '|x',
            'space' => ' ',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideValueThatIsAnOrSeparator
     */
    public function testFromStringReturnsOrSeparatorWhenValueIsAnOrSeparator(string $value): void
    {
        $separator = Composer\OrSeparator::fromString($value);

        self::assertSame($value, $separator->toString());
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsAnOrSeparator(): iterable
    {
        $values = [
            'pipe' => '|',
            'pipe-pipe' => '||',
            'pipe-pipe-with-spaces' => ' || ',
            'pipe-with-spaces' => ' | ',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }
}
