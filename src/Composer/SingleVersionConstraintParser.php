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
 */
final class SingleVersionConstraintParser
{
    /**
     * @throws InvalidSingleVersionConstraint
     */
    public static function parse(string $value): SingleVersionConstraint
    {
        try {
            return InlineAliasVersionConstraint::fromString($value);
        } catch (InvalidInlineAliasVersionConstraint $invalidInlineAliasVersionConstraint) {
        }

        return self::parseWithoutInlineAlias($value);
    }

    /**
     * @throws InvalidSingleVersionConstraint
     */
    public static function parseWithoutInlineAlias(string $value): SingleVersionConstraint
    {
        try {
            return StabilityFlagVersionConstraint::fromString($value);
        } catch (InvalidStabilityFlagVersionConstraint $invalidStabilityFlagVersionConstraint) {
        }

        return self::parseWithoutStabilityFlag($value);
    }

    /**
     * @throws InvalidSingleVersionConstraint
     */
    public static function parseWithoutStabilityFlag(string $value): SingleVersionConstraint
    {
        try {
            return CommitReferenceVersionConstraint::fromString($value);
        } catch (InvalidCommitReferenceVersionConstraint $invalidCommitReferenceVersionConstraint) {
        }

        return self::parseWithoutCommitReference($value);
    }

    /**
     * @throws InvalidSingleVersionConstraint
     */
    public static function parseWithoutCommitReference(string $value): SingleVersionConstraint
    {
        $factories = [
            static function (string $value): SingleVersionConstraint {
                return AnyVersionConstraint::fromString($value);
            },
            static function (string $value): SingleVersionConstraint {
                return TildeVersionRange::fromString($value);
            },
            static function (string $value): SingleVersionConstraint {
                return CaretVersionRange::fromString($value);
            },
            static function (string $value): SingleVersionConstraint {
                return WildcardVersionRange::fromString($value);
            },
            static function (string $value): SingleVersionConstraint {
                return HyphenatedVersionRange::fromString($value);
            },
            static function (string $value): SingleVersionConstraint {
                return ExactVersionConstraint::fromString($value);
            },
            static function (string $value): SingleVersionConstraint {
                return GreaterThanOrEqualVersionRange::fromString($value);
            },
            static function (string $value): SingleVersionConstraint {
                return GreaterThanVersionRange::fromString($value);
            },
            static function (string $value): SingleVersionConstraint {
                return LessThanOrEqualVersionRange::fromString($value);
            },
            static function (string $value): SingleVersionConstraint {
                return LessThanVersionRange::fromString($value);
            },
            static function (string $value): SingleVersionConstraint {
                return NotEqualVersionConstraint::fromString($value);
            },
        ];

        foreach ($factories as $factory) {
            try {
                return $factory($value);
            } catch (\InvalidArgumentException $exception) {
            }
        }

        throw InvalidSingleVersionConstraint::notRecognizedByComposer($value);
    }
}
