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

final class AnyVersionConstraintProvider extends AbstractDataProvider
{
    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function valid(): \Generator
    {
        yield from self::provideValues([
            'any-asterisk' => '*',
            'any-asterisk-asterisk' => '*.*',
            'any-uppercase-v-asterisk' => 'V*',
            'any-uppercase-x' => 'X',
            'any-v-asterisk' => 'v*',
            'any-x' => 'x',
            'any-x-x-asterisk' => 'x.x.*',
        ]);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function invalid(): \Generator
    {
        yield from self::provideInvalidValues([
            'any-asterisk-one' => '*.1',
            'any-x-x' => 'xx',
        ]);
    }
}
