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

final class InlineAliasVersionConstraintProvider extends AbstractDataProvider
{
    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function valid(): \Generator
    {
        yield from self::provideValues([
            'inline-alias-branch-dev-main-as-major-one-minor-zero-x-dev' => 'dev-main as 1.0.x-dev',
            'inline-alias-commit-reference-as-major-one-minor-zero' => 'dev-main#abc123 as 1.0',
            'inline-alias-greater-than-or-equal-whitespace-major-one-minor-zero-as-major-one-minor-zero' => '>= 1.0 as 1.0',
            'inline-alias-major-minor-one-patch-zero-as-major-minor-one-patch-zero' => '4.1.0 as 4.1.0',
            'inline-alias-major-one-minor-zero-as-word' => '1.0 as foo',
            'inline-alias-stability-flag-as-major-one-minor-zero' => '1.0@dev as 1.0',
            'inline-alias-tilde-major-one-minor-zero-as-major-one-minor-zero' => '~1.0 as 1.0',
        ]);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function invalid(): \Generator
    {
        yield from self::provideInvalidValues([
            'inline-alias-as-major-one-minor-zero' => 'as 1.0',
            'inline-alias-invalid-stability-flag-as-major-one-minor-zero' => '1.0@foo as 1.0',
            'inline-alias-major-one-minor-zero-as' => '1.0 as',
        ]);
    }
}
