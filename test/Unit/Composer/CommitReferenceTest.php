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
 * @covers \Ergebnis\VersionConstraint\Composer\CommitReference
 *
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidCommitReference
 */
final class CommitReferenceTest extends Framework\TestCase
{
    /**
     * @dataProvider provideValueThatIsNotACommitReference
     */
    public function testFromStringThrowsInvalidCommitReferenceWhenValueIsNotACommitReference(string $value): void
    {
        $this->expectException(Composer\InvalidCommitReference::class);

        Composer\CommitReference::fromString($value);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsNotACommitReference(): iterable
    {
        $values = [
            'empty' => '',
            'space' => ' ',
            'with-inner-space' => 'abc 123',
            'with-leading-space' => ' abc123',
            'with-trailing-space' => 'abc123 ',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideValueThatIsACommitReference
     */
    public function testFromStringReturnsCommitReferenceWhenValueIsACommitReference(string $value): void
    {
        $separator = Composer\CommitReference::fromString($value);

        self::assertSame($value, $separator->toString());
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsACommitReference(): iterable
    {
        $values = [
            'branch-like' => 'feature/foo',
            'full-hash' => '0123456789abcdef0123456789abcdef01234567',
            'hexadecimal' => 'abc123',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }
}
