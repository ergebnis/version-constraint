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

final class StabilityFlagVersionConstraintProvider extends AbstractDataProvider
{
    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function valid(): \Generator
    {
        yield from self::provideValues([
            'stability-flag-any-dev' => '*@dev',
            'stability-flag-branch-dev-main-dev' => 'dev-main@dev',
            'stability-flag-caret-major-one-minor-zero-beta' => '^1.0@beta',
            'stability-flag-commit-reference-dev' => 'dev-main#abc123@dev',
            'stability-flag-dev' => '@dev',
            'stability-flag-greater-than-or-equal-whitespace-major-one-minor-zero-dev' => '>= 1.0@dev',
            'stability-flag-major-one-minor-zero-rc' => '1.0@RC',
            'stability-flag-major-one-minor-zero-stable' => '1.0@stable',
            'stability-flag-major-one-minor-zero-uppercase-dev' => '1.0@DEV',
        ]);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function invalid(): \Generator
    {
        yield from self::provideInvalidValues([
            'stability-flag-hyphenated-dev' => '1.0 - 2.0@dev',
            'stability-flag-major-one-minor-zero-unknown' => '1.0@foo',
            'stability-flag-tilde-greater-than-major-one-minor-zero-dev' => '~>1.0@dev',
        ]);
    }
}
