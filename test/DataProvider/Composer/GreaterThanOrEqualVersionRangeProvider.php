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

final class GreaterThanOrEqualVersionRangeProvider extends AbstractDataProvider
{
    /**
     * @see https://getcomposer.org/doc/articles/versions.md#version-range
     *
     * @return \Generator<string, array{0: string}>
     */
    public static function valid(): \Generator
    {
        yield from self::provideValues([
            'greater-than-or-equal-branch-dev-main' => '>=dev-main',
            'greater-than-or-equal-major-one' => '>=1',
            'greater-than-or-equal-major-one-minor' => '>=1.2',
            'greater-than-or-equal-major-one-minor-patch' => '>=1.2.3',
            'greater-than-or-equal-major-one-minor-patch-extra' => '>=1.2.3.4',
            'greater-than-or-equal-major-one-whitespace-dev' => '>=1 -dev',
            'greater-than-or-equal-major-zero' => '>=0',
            'greater-than-or-equal-v-major-one' => '>=v1',
            'greater-than-or-equal-v-major-one-minor-patch' => '>=v1.2.3',
            'greater-than-or-equal-whitespace-major-one-minor-zero' => '>= 1.0',
            'greater-than-or-equal-whitespace-major-one-minor-zero-as-major-one-minor-zero' => '>= 1.0 as 1.0',
            'greater-than-or-equal-whitespace-major-one-minor-zero-stability-flag-dev' => '>= 1.0@dev',
        ]);
    }
}
