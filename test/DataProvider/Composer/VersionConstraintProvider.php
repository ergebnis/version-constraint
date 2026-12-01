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

namespace Ergebnis\VersionConstraint\Test\DataProvider\Composer;

final class VersionConstraintProvider extends AbstractDataProvider
{
    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function valid(): \Generator
    {
        yield from self::provideValues([
            'and-comma' => '>=1.0,<2.0',
            'and-comma-commit-reference-with-trailing-new-line' => "dev-main#abc\n,<2",
            'and-comma-hyphenated-with-trailing-new-line' => "1.0 - 2.0\n,<2",
            'and-comma-inline-alias-with-trailing-new-line' => "dev-main as 1.0\n,<2",
            'and-comma-inline-alias-with-trailing-tab' => "1.0 as foo\t , 1.0",
            'and-comma-or-pipe' => '>=4.0,<4.5|^5.0',
            'and-comma-stability-flag-with-trailing-new-line' => "^1.0@dev\n,<2",
            'and-comma-stability-flag-with-trailing-tab' => "1.0@dev\t , 1.0",
            'and-comma-whitespace' => '>=1.0, <2.0',
            'and-whitespace' => '>=1.0 <2.0',
            'and-whitespace-or-pipe-pipe' => '>=1.0 <1.5 || ^2.0',
            'caret-v-major-minor-patch' => '^v6.4.4',
            'leading-and-trailing-whitespace' => '  ^1.0  ',
            'or-hyphenated-pipe-pipe-exact' => '1.0 - 2.0 || 3.0',
            'or-inline-alias-pipe-pipe-caret' => 'dev-main as 1.0.x-dev || ^2.0',
            'or-pipe' => '^1.0|^2.0',
            'or-pipe-pipe' => '^1.0 || ^2.0',
            'or-pipe-pipe-without-whitespace' => '^1||^2',
            'or-stability-flag-pipe-pipe-caret' => '^1.0@beta || ^2.0',
            'tilde-major-minor' => '~8.3',
        ]);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function invalid(): \Generator
    {
        yield from self::provideInvalidValues([
            'and-comma-branch-with-dev-suffix-and-trailing-tab' => "foo-dev\t,<2",
            'and-comma-caret-with-trailing-new-line' => "^1\n,0.0.x-dev",
            'and-comma-comma' => '>=1.0,,<2.0',
            'and-comma-greater-than-or-equal-branch-with-dev-suffix-and-trailing-tab' => ">=foo-dev\t,<2",
            'empty' => '',
            'hyphenated-without-to' => '1.0 -',
            'or-pipe-pipe-only' => '||',
            'or-trailing-pipe-pipe' => '^1.0 ||',
        ]);
    }
}
