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

namespace Ergebnis\VersionConstraint\Composer;

/**
 * @internal
 *
 * @see https://github.com/composer/semver/blob/3.6.0/src/VersionParser.php
 */
final class Pattern
{
    public const AND_SEPARATOR = '{(?<!^|as|[=>< ,]) *(?<!-)[, ](?!-) *(?!,|as|$)}';
    public const COMMIT_REFERENCE = '{^(?P<constraint>dev-[^,\s@]+?|[^,\s@]+?\.x-dev)#(?P<commitReference>.+)$}i';
    public const INLINE_ALIAS = '{^(?P<aliased>[^,\s]++)(?P<separator> ++as ++)(?P<alias>[^,\s]++)$}';
    public const MODIFIER = '[._-]?(?:(stable|beta|b|RC|alpha|a|patch|pl|p)((?:[.-]?\d+)*+)?)?([.-]?dev)?';
    public const NUMERIC_VERSION = 'v?(\d++)(?:\.(\d++))?(?:\.(\d++))?(?:\.(\d++))?(?:' . self::MODIFIER . '|\.([xX*][.-]?dev))(?:\+[^\s]+)?';
    public const OR_SEPARATOR = '{\s*\|\|?\s*}';
    public const STABILITIES = 'stable|RC|beta|alpha|dev';
    public const STABILITY_FLAG = '{^(?P<constraint>[^,\s]*?)@(?P<stabilityFlag>' . self::STABILITIES . ')$}i';
}
