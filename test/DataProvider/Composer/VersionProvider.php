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

final class VersionProvider extends AbstractDataProvider
{
    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function validButNotNumeric(): \Generator
    {
        yield from self::provideVersions([
            'version-branch-default' => 'default',
            'version-branch-dev-and-build-metadata' => 'dev-main+build',
            'version-branch-dev-comma-dash' => 'dev-a,-b',
            'version-branch-dev-feature-with-dash' => 'dev-feature-x',
            'version-branch-dev-main' => 'dev-main',
            'version-branch-dev-uppercase' => 'DEV-main',
            'version-branch-master' => 'master',
            'version-branch-trunk' => 'trunk',
            'version-date' => '2010-01-02',
            'version-date-and-time' => '2010.01.02.10.11',
            'version-date-and-time-with-colons' => '2010-01-02:10:11',
            'version-major-one-whitespace-dev' => '1 -dev',
        ]);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function validNumeric(): \Generator
    {
        yield from self::provideVersions([
            'version-date-without-separators' => '20100102',
            'version-major-large-minor-large-patch-one-stability-stable' => '201903.205830.1-stable',
            'version-major-large-minor-zero' => '201903.0',
            'version-major-large-minor-zero-stability-beta' => '201903.0-beta',
            'version-major-large-minor-zero-stability-stable' => '201903.0-stable',
            'version-major-leading-zero-one' => '01',
            'version-major-minor-asterisk-dev' => '2.*-dev',
            'version-major-minor-asterisk-separator-dot-dev' => '2.*.dev',
            'version-major-minor-asterisk-separator-none-dev' => '2.*dev',
            'version-major-minor-uppercase-x-dev' => '2.X-dev',
            'version-major-minor-x-dev' => '2.x-dev',
            'version-major-minor-x-dev-and-build-metadata' => '2.x-dev+meta',
            'version-major-minor-x-separator-dot-dev' => '2.x.dev',
            'version-major-minor-x-separator-none-dev' => '2.xdev',
            'version-major-minor-zero-patch-extra-x-dev' => '2.0.3.x-dev',
            'version-major-minor-zero-patch-x-dev' => '2.0.x-dev',
            'version-major-one' => '1',
            'version-major-one-dev' => '1-dev',
            'version-major-one-minor' => '1.2',
            'version-major-one-minor-patch' => '1.2.3',
            'version-major-one-minor-patch-and-build-metadata' => '1.2.3+20130313144700',
            'version-major-one-minor-patch-extra' => '1.2.3.4',
            'version-major-one-minor-patch-extra-stability-beta' => '1.2.3.4-beta',
            'version-major-one-minor-patch-extra-stability-rc-and-number' => '1.2.3.4-RC1',
            'version-major-one-minor-patch-stability-dev' => '1.2.2-dev',
            'version-major-one-minor-patch-stability-stable' => '1.2.2-stable',
            'version-major-one-minor-separator-dot-stability-beta' => '1.2.beta',
            'version-major-one-minor-separator-none-stability-beta' => '1.2beta',
            'version-major-one-minor-separator-underscore-stability-beta' => '1.2_beta',
            'version-major-one-minor-stability-a' => '1.2-a',
            'version-major-one-minor-stability-alpha' => '1.2-alpha',
            'version-major-one-minor-stability-b' => '1.2-b',
            'version-major-one-minor-stability-beta' => '1.2-beta',
            'version-major-one-minor-stability-beta-and-dev' => '1.2-beta-dev',
            'version-major-one-minor-stability-beta-and-large-number' => '1.2-beta10',
            'version-major-one-minor-stability-beta-and-number' => '1.2-b2',
            'version-major-one-minor-stability-beta-and-numbers' => '1.2-beta1.2.3',
            'version-major-one-minor-stability-beta-separator-dash-and-number' => '1.2-b-2',
            'version-major-one-minor-stability-beta-separator-dash-and-numbers' => '1.2-beta-1-2',
            'version-major-one-minor-stability-beta-separator-dot-and-number' => '1.2-b.2',
            'version-major-one-minor-stability-p' => '1.2-p',
            'version-major-one-minor-stability-patch' => '1.2-patch',
            'version-major-one-minor-stability-pl' => '1.2-pl',
            'version-major-one-minor-stability-rc' => '1.2-rc',
            'version-major-one-minor-stability-uppercase-beta' => '1.2-BETA',
            'version-major-one-minor-stability-uppercase-dev' => '1.2-DEV',
            'version-major-one-minor-stability-uppercase-rc' => '1.2-RC',
            'version-major-one-minor-zero' => '1.0',
            'version-major-one-minor-zero-and-build-metadata' => '1.0+build',
            'version-major-one-minor-zero-patch-zero' => '1.0.0',
            'version-major-one-minor-zero-patch-zero-stability-rc-separator-dot-and-number' => '1.0.0-RC.2',
            'version-major-one-minor-zero-stability-beta-and-number' => '1.0-beta1',
            'version-major-one-minor-zero-stability-stable-uppercase' => '1.0-STABLE',
            'version-major-one-stability-beta' => '1-beta',
            'version-major-one-trailing-separator-dash' => '1-',
            'version-major-one-trailing-separator-dot' => '1.',
            'version-major-one-trailing-separator-underscore' => '1_',
            'version-major-one-x-dev' => '1.x-dev',
            'version-major-zero' => '0',
            'version-major-zero-minor-x-dev' => '0.x-dev',
            'version-uppercase-v-major-one' => 'V1',
            'version-v-major-minor-x-dev' => 'v2.x-dev',
            'version-v-major-one' => 'v1',
            'version-v-major-one-minor' => 'v1.2',
            'version-v-major-one-minor-stability-beta' => 'v1.2-beta',
        ]);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function invalid(): \Generator
    {
        yield from self::provideInvalidVersions([
            'version-caret-major-one' => '^1',
            'version-empty' => '',
            'version-hyphenated' => '1.0-2.0',
            'version-major-large-minor-large-patch-large-extra-large-stability-a' => '201903.201903.201903.201903a',
            'version-major-minor-x-separator-underscore-dev' => '2.x_dev',
            'version-tilde-major-one-minor-zero' => '~1.0',
            'version-wildcard-major-one-minor-asterisk' => '1.*',
            'version-wildcard-major-one-minor-x' => '1.x',
        ]);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function validBranchesWithDevSuffix(): \Generator
    {
        yield from self::provideValues([
            'version-branch-with-dev-suffix' => 'main-dev',
            'version-branch-with-slash-and-dev-suffix' => 'feature/foo-dev',
        ]);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function validForComposerButNotVersions(): \Generator
    {
        yield from self::provideValues([
            'version-branch-and-separator-comma' => 'dev-a,^1.0',
            'version-branch-and-separator-whitespace' => 'dev-a ^1.0',
            'version-branch-comma-dash-inline-alias' => 'dev-a,-b as 1.0',
            'version-branch-inline-alias' => 'dev-main as 1.0',
            'version-branch-or-separator-pipe' => 'dev-a|^1.0',
            'version-branch-or-separator-pipe-pipe-with-whitespace' => 'dev-a || ^1.0',
            'version-branch-stability-flag' => 'dev-main@dev',
            'version-branch-trailing-whitespace' => 'dev-main ',
            'version-inline-alias' => '1.0 as 1.0',
            'version-leading-whitespace' => ' 1.0',
            'version-stability-flag' => '1.0@beta',
            'version-trailing-newline' => "1.0\n",
            'version-trailing-whitespace' => '1.0 ',
        ]);
    }
}
