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
    private const PATTERN_BRANCH_WITH_DEV_SUFFIX = '{^[0-9a-zA-Z-./]+$}';
    private const PATTERN_COMPARISON = '{^(?P<operator><>|!=|>=?|<=?|==?)?\s*(?P<operand>\S[^\n]*)}';
    private const PATTERN_STABILITY_FLAG_SUFFIX = '{^(?P<version>.*)@(?:' . Pattern::STABILITIES . ')$}i';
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
        try {
            $operatorAndVersion = self::operatorAndVersion($value);
        } catch (InvalidVersion $invalidVersion) {
            throw InvalidVersion::notRecognizedByComposer($value);
        }

        return new self(
            $value,
            $operatorAndVersion[0],
            $operatorAndVersion[1],
        );
    }

    /**
     * @throws InvalidVersion
     */
    public function withVersion(Version $version): self
    {
        $value = $this->toStringWithVersion($version);

        try {
            $operatorAndVersion = self::operatorAndVersion($value);
        } catch (InvalidVersion $invalidVersion) {
            throw InvalidVersion::notRecognizedByComposer($value);
        }

        return new self(
            $value,
            $operatorAndVersion[0],
            $operatorAndVersion[1],
        );
    }

    public function toStringWithVersion(Version $version): string
    {
        $whitespace = \strspn(
            $this->value,
            " \t\n\r\x0B\f",
            \strlen($this->operator->toString()),
        );

        $prefix = \substr(
            $this->value,
            0,
            \strlen($this->operator->toString()) + $whitespace,
        );

        $rest = \substr(
            $this->value,
            \strlen($prefix) + \strlen($this->version->toString()),
        );

        return \sprintf(
            '%s%s%s',
            $prefix,
            $version->toString(),
            $rest,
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

    /**
     * @throws InvalidVersion
     *
     * @return array{0: ComparisonOperator, 1: Version}
     */
    private static function operatorAndVersion(string $value): array
    {
        $prefixes = [
            Pattern::INLINE_ALIAS,
            Pattern::STABILITY_FLAG,
            Pattern::COMMIT_REFERENCE,
        ];

        foreach ($prefixes as $prefix) {
            if (1 === \preg_match($prefix, $value)) {
                throw InvalidVersion::notRecognizedByComposer($value);
            }
        }

        if (1 !== \preg_match(self::PATTERN_COMPARISON, $value, $matches)) {
            throw InvalidVersion::notRecognizedByComposer($value);
        }

        $operand = \trim($matches['operand']);

        if (1 === \preg_match(Pattern::INLINE_ALIAS, $operand, $inlineAliasMatches)) {
            $operand = $inlineAliasMatches['aliased'];
        }

        if (1 === \preg_match(self::PATTERN_STABILITY_FLAG_SUFFIX, $operand, $stabilityFlagMatches)) {
            $operand = $stabilityFlagMatches['version'];
        }

        $version = Version::fromString($operand);

        if (
            self::isRecoveredBranch($version)
            && !self::allowsRecoveredBranch($matches['operand'])
        ) {
            throw InvalidVersion::notRecognizedByComposer($value);
        }

        return [
            ComparisonOperator::fromString($matches['operator']),
            $version,
        ];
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

        if (1 === \preg_match(self::PATTERN_BRANCH_WITH_DEV_SUFFIX, $operand)) {
            return true;
        }

        return false;
    }
}
