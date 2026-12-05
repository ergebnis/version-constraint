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

final class NotEqualVersionConstraintProvider extends AbstractDataProvider
{
    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function valid(): \Generator
    {
        yield from self::provideValues([
            'not-equal-branch-dev-main' => '!=dev-main',
            'not-equal-exclamation-major-one-minor-zero' => '!=1.0',
            'not-equal-exclamation-whitespace-major-one-minor-zero' => '!= 1.0',
            'not-equal-less-than-greater-than-major-one-minor-zero' => '<>1.0',
            'not-equal-v-major-one-minor-patch' => '!=v1.2.3',
        ]);
    }
}
