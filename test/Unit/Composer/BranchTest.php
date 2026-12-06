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
 * @covers \Ergebnis\VersionConstraint\Composer\Branch
 *
 * @uses \Ergebnis\VersionConstraint\Composer\InvalidBranch
 */
final class BranchTest extends Framework\TestCase
{
    use Test\Util\Helper;

    /**
     * @dataProvider provideValueThatIsNotABranch
     */
    public function testFromStringThrowsInvalidBranchWhenValueIsNotABranch(string $value): void
    {
        $this->expectException(Composer\InvalidBranch::class);

        Composer\Branch::fromString($value);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueThatIsNotABranch(): iterable
    {
        $values = [
            'dev-prefix-only' => 'dev-',
            'dev-prefix-with-name-containing-whitespace' => 'dev-feature foo',
            'dev-prefix-with-name-ending-with-new-line' => "dev-main\n",
            'empty' => '',
            'name-without-dev-prefix' => 'main',
            'numeric-version' => '1.0.0.0',
            'numeric-version-with-dev-suffix' => '1.0.9999999.9999999-dev',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    public function testFromStringReturnsBranchWhenValueIsABranch(): void
    {
        $value = \sprintf(
            'dev-%s',
            self::faker()->word(),
        );

        $branch = Composer\Branch::fromString($value);

        self::assertSame($value, $branch->toString());
    }
}
