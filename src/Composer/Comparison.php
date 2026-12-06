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
final class Comparison
{
    private const COMPARISON = '{^(?P<operator><>|!=|>=?|<=?|==?)?\s*(?P<operand>\S[^\n]*)}';
    private string $value;
    private ComparisonOperator $operator;
    private Version $version;

    private function __construct(
        string $value,
        ComparisonOperator $operator,
        Version $version
    ) {
        $this->value = $value;
        $this->operator = $operator;
        $this->version = $version;
    }

    /**
     * @throws InvalidVersion
     */
    public static function fromString(string $value): self
    {
        if (1 !== \preg_match(self::COMPARISON, $value, $matches)) {
            throw InvalidVersion::notRecognizedByComposer($value);
        }

        $version = Version::fromString(\trim($matches['operand']));

        if (
            self::isRecoveredBranch($version)
            && !self::allowsRecoveredBranch($matches['operand'])
        ) {
            throw InvalidVersion::notRecognizedByComposer($value);
        }

        return new self(
            $value,
            ComparisonOperator::fromString($matches['operator']),
            $version,
        );
    }

    public function toString(): string
    {
        return $this->value;
    }

    public function operator(): ComparisonOperator
    {
        return $this->operator;
    }

    public function version(): Version
    {
        return $this->version;
    }

    private static function isRecoveredBranch(Version $version): bool
    {
        $value = $version->toString();

        if (0 === \stripos($value, 'dev-')) {
            return false;
        }

        $branch = \substr(
            $value,
            0,
            -4,
        );

        if ('dev-' . $branch === $version->toNormalizedVersion()->toString()) {
            return true;
        }

        return false;
    }

    /**
     * @see https://github.com/composer/semver/blob/3.6.0/src/VersionParser.php#L563-L571
     */
    private static function allowsRecoveredBranch(string $operand): bool
    {
        if ('-dev' !== \substr($operand, -4)) {
            return false;
        }

        return true;
    }
}
