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

final class CommitReferenceVersionConstraintProvider extends AbstractDataProvider
{
    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function valid(): \Generator
    {
        yield from self::provideValues([
            'commit-reference-branch-dev-main' => 'dev-main#abc123',
            'commit-reference-caret-major-minor-x-dev' => '^2.x-dev#abc123',
            'commit-reference-greater-than-or-equal-major-one-minor-x-dev' => '>=1.x-dev#abc123',
            'commit-reference-major-one-minor-x-dev' => '1.x-dev#abc123',
            'commit-reference-tilde-major-one-minor-x-dev' => '~1.x-dev#abc123',
        ]);
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function invalid(): \Generator
    {
        yield from self::provideInvalidValues([
            'commit-reference-major-one-minor-zero' => '1.0#abc123',
            'commit-reference-tilde-greater-than-major-one-minor-x-dev' => '~>1.x-dev#abc123',
        ]);
    }
}
