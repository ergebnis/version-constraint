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
 * @covers \Ergebnis\VersionConstraint\Composer\HyphenatedVersionRangeSeparator
 *
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidHyphenatedVersionRangeSeparator
 */
final class HyphenatedVersionRangeSeparatorTest extends Framework\TestCase
{
    /**
     * @dataProvider provideValueThatIsNotAHyphenatedVersionRangeSeparator
     */
    public function testFromStringThrowsInvalidHyphenatedVersionRangeSeparatorWhenValueIsNotAHyphenatedVersionRangeSeparator(string $value): void
    {
        $this->expectException(Composer\InvalidHyphenatedVersionRangeSeparator::class);

        Composer\HyphenatedVersionRangeSeparator::fromString($value);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsNotAHyphenatedVersionRangeSeparator(): iterable
    {
        $values = [
            'as' => ' as ',
            'comma' => ' , ',
            'empty' => '',
            'hyphen-hyphen' => ' -- ',
            'hyphen-without-leading-whitespace' => '- ',
            'hyphen-without-trailing-whitespace' => ' -',
            'hyphen-without-whitespace' => '-',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideValueThatIsAHyphenatedVersionRangeSeparator
     */
    public function testFromStringReturnsHyphenatedVersionRangeSeparatorWhenValueIsAHyphenatedVersionRangeSeparator(string $value): void
    {
        $separator = Composer\HyphenatedVersionRangeSeparator::fromString($value);

        self::assertSame($value, $separator->toString());
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsAHyphenatedVersionRangeSeparator(): iterable
    {
        $values = [
            'hyphen-with-one-space-before-and-after' => ' - ',
            'hyphen-with-one-space-before-and-two-spaces-after' => ' -  ',
            'hyphen-with-two-spaces-before-and-after' => '  -  ',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }
}
