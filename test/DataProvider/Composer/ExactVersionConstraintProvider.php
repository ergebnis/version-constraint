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

final class ExactVersionConstraintProvider extends AbstractDataProvider
{
    /**
     * @see https://getcomposer.org/doc/articles/versions.md#exact-version-constraint
     *
     * @return \Generator<string, array{0: string}>
     */
    public static function valid(): \Generator
    {
        yield from self::provideValues([
            'exact-branch-comma-dash' => 'dev-a,-b',
            'exact-branch-dev-main' => 'dev-main',
            'exact-branch-master' => 'master',
            'exact-branch-with-dev-suffix' => 'main-dev',
            'exact-branch-with-slash-and-dev-suffix' => 'feature/foo-dev',
            'exact-date' => '2010-01-02',
            'exact-equal-equal-major-one-minor-zero' => '==1.0',
            'exact-equal-major-one-minor-zero' => '=1.0',
            'exact-equal-whitespace-major-one-minor-zero' => '= 1.0',
            'exact-major-one' => '1',
            'exact-major-one-minor' => '1.2',
            'exact-major-one-minor-patch' => '1.2.3',
            'exact-major-one-minor-patch-extra' => '1.2.3.4',
            'exact-major-one-minor-x-dev' => '1.x-dev',
            'exact-major-one-minor-zero-and-build-metadata' => '1.0+build',
            'exact-major-one-minor-zero-stability-beta' => '1.0-beta',
            'exact-major-zero' => '0',
            'exact-uppercase-v-major-one' => 'V1',
            'exact-v-major-one' => 'v1',
            'exact-v-major-one-minor' => 'v1.2',
            'exact-v-major-one-minor-patch' => 'v1.2.3',
            'exact-v-major-one-minor-patch-extra' => 'v1.2.3.4',
        ]);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function invalid(): \Generator
    {
        yield from self::provideInvalidValues([
            'exact-empty' => '',
            'exact-equal-greater-than-major-one-minor-zero' => '=>1.0',
            'exact-hyphenated-without-whitespace' => '1.0-2.0',
        ]);
    }
}
