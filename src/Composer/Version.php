<?php

declare(strict_types=1);

/**
 * Copyright (c) 2023 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/version-constraint
 */

namespace Ergebnis\VersionConstraint\Composer;

/**
 * @see https://github.com/composer/semver/blob/3.6.0/src/VersionParser.php
 */
final class Version
{
    private const KIND_DATE = 'date';
    private const KIND_NAMED_BRANCH = 'named-branch';
    private const KIND_NUMERIC = 'numeric';
    private const KIND_NUMERIC_BRANCH = 'numeric-branch';
    private const PATTERN_BRANCH_WITH_DEV_SUFFIX = '{^[0-9a-zA-Z-./]+$}';
    private const PATTERN_BUILD_METADATA = <<<'EOD'
        {
            ^
            (?<version>[^,\s+]++)
            \+
            [^\s]++
            $
        }x
        EOD;
    private const PATTERN_CLASSICAL_VERSION = <<<'EOD'
        {
            ^
            v?
            (?<major>\d{1,5}+)
            (?<minor>\.\d++)?
            (?<patch>\.\d++)?
            (?<build>\.\d++)?
            [._-]?
            (?:
                (?<stability>stable|beta|b|RC|alpha|a|patch|pl|p)
                (?<stabilityNumber>(?:[.-]?\d+)*+)?
            )?
            (?<dev>[.-]?dev)?
            $
        }ix
        EOD;
    private const PATTERN_DATE_VERSION = <<<'EOD'
        {
            ^
            v?
            (?<date>\d{4}(?:[.:-]?\d{2}){1,6}(?:[.:-]?\d{1,3}){0,2})
            [._-]?
            (?:
                (?<stability>stable|beta|b|RC|alpha|a|patch|pl|p)
                (?<stabilityNumber>(?:[.-]?\d+)*+)?
            )?
            (?<dev>[.-]?dev)?
            $
        }ix
        EOD;
    private const PATTERN_DEV_BRANCH = <<<'EOD'
        {
            (?<branch>.*?)
            [.-]?
            dev
            $
        }ix
        EOD;
    private const PATTERN_NUMERIC_BRANCH = <<<'EOD'
        {
            ^
            v?
            (?<major>\d++)
            (?<minor>\.(?:\d++|[xX*]))?
            (?<patch>\.(?:\d++|[xX*]))?
            (?<build>\.(?:\d++|[xX*]))?
            $
        }ix
        EOD;
    private const PATTERN_PREFIXED_NUMERIC_VERSION = '{^[vV]\d}';
    private const PATTERN_STABILITY_FLAG_SUFFIX = '{@(?:' . Pattern::STABILITIES . ')$}i';
    private string $value;
    private string $kind;
    private NormalizedVersion $normalizedVersion;

    private function __construct(
        string $value,
        string $kind,
        NormalizedVersion $normalizedVersion
    ) {
        $this->value = $value;
        $this->kind = $kind;
        $this->normalizedVersion = $normalizedVersion;
    }

    /**
     * @throws InvalidVersion
     */
    public static function fromString(string $value): self
    {
        if (\trim($value) !== $value) {
            throw InvalidVersion::notRecognizedByComposer($value);
        }

        if (1 === \preg_match(self::PATTERN_STABILITY_FLAG_SUFFIX, $value)) {
            throw InvalidVersion::notRecognizedByComposer($value);
        }

        if (1 === \preg_match(Pattern::OR_SEPARATOR, $value)) {
            throw InvalidVersion::notRecognizedByComposer($value);
        }

        if (1 === \preg_match(Pattern::AND_SEPARATOR, $value)) {
            throw InvalidVersion::notRecognizedByComposer($value);
        }

        try {
            $version = self::fromValidatedString($value);
        } catch (InvalidNormalizedVersion $invalidNormalizedVersion) {
            throw InvalidVersion::notRecognizedByComposer($value);
        }

        return $version;
    }

    public function toString(): string
    {
        return $this->value;
    }

    public function toNormalizedVersion(): NormalizedVersion
    {
        return $this->normalizedVersion;
    }

    public function isNumeric(): bool
    {
        return self::KIND_NUMERIC === $this->kind;
    }

    public function isDate(): bool
    {
        return self::KIND_DATE === $this->kind;
    }

    public function isNumericBranch(): bool
    {
        return self::KIND_NUMERIC_BRANCH === $this->kind;
    }

    public function isNamedBranch(): bool
    {
        return self::KIND_NAMED_BRANCH === $this->kind;
    }

    public function stability(): Stability
    {
        $normalizedVersion = $this->normalizedVersion->toString();

        if (0 === \strpos($normalizedVersion, 'dev-')) {
            return Stability::dev();
        }

        if ('-dev' === \substr($normalizedVersion, -4)) {
            return Stability::dev();
        }

        if (1 === \preg_match('{-(?P<stability>RC|beta|alpha)(?:[.-]?\d+)*$}', $normalizedVersion, $matches)) {
            return Stability::fromString($matches['stability']);
        }

        return Stability::stable();
    }

    /**
     * @throws InvalidNumericVersion
     */
    public function toNumericVersion(): NumericVersion
    {
        if (!$this->isNumeric()) {
            throw InvalidNumericVersion::notRecognizedByComposer($this->value);
        }

        return NumericVersion::fromString($this->value);
    }

    public function withoutPrefix(): self
    {
        if (1 !== \preg_match(self::PATTERN_PREFIXED_NUMERIC_VERSION, $this->value)) {
            return $this;
        }

        return new self(
            \substr(
                $this->value,
                1,
            ),
            $this->kind,
            $this->normalizedVersion,
        );
    }

    /**
     * @throws InvalidNormalizedVersion
     * @throws InvalidVersion
     */
    private static function fromValidatedString(string $value): self
    {
        $version = $value;

        $branchNamesWithoutPrefix = [
            'default',
            'master',
            'trunk',
        ];

        if (\in_array($version, $branchNamesWithoutPrefix, true)) {
            $version = 'dev-' . $version;
        }

        if (0 === \stripos($version, 'dev-')) {
            $branch = \substr(
                $version,
                4,
            );

            return new self(
                $value,
                self::KIND_NAMED_BRANCH,
                NormalizedVersion::fromString('dev-' . $branch),
            );
        }

        if (1 === \preg_match(self::PATTERN_BUILD_METADATA, $version, $matches)) {
            $version = $matches['version'];
        }

        if (1 === \preg_match(self::PATTERN_CLASSICAL_VERSION, $version, $matches)) {
            $numeric = $matches['major'];

            $groups = [
                'minor',
                'patch',
                'build',
            ];

            foreach ($groups as $group) {
                $numeric .= self::partOrZero(
                    $matches,
                    $group,
                );
            }

            return new self(
                $value,
                self::KIND_NUMERIC,
                self::withModifier(
                    $numeric,
                    $matches,
                ),
            );
        }

        if (1 === \preg_match(self::PATTERN_DATE_VERSION, $version, $matches)) {
            return new self(
                $value,
                self::KIND_DATE,
                self::withModifier(
                    \str_replace(
                        [
                            ':',
                            '-',
                        ],
                        '.',
                        $matches['date'],
                    ),
                    $matches,
                ),
            );
        }

        if (
            1 === \preg_match(self::PATTERN_DEV_BRANCH, $version, $matches)
            && 1 === \preg_match(self::PATTERN_NUMERIC_BRANCH, \trim($matches['branch']), $numericBranchMatches)
        ) {
            return new self(
                $value,
                self::KIND_NUMERIC_BRANCH,
                self::normalizeNumericBranch($numericBranchMatches),
            );
        }

        if (
            '-dev' === \substr($value, -4)
            && 1 === \preg_match(self::PATTERN_BRANCH_WITH_DEV_SUFFIX, $value)
        ) {
            $branch = \substr(
                $value,
                0,
                -4,
            );

            return new self(
                $value,
                self::KIND_NAMED_BRANCH,
                NormalizedVersion::fromString('dev-' . $branch),
            );
        }

        throw InvalidVersion::notRecognizedByComposer($value);
    }

    /**
     * @param array<int|string, string> $matches
     */
    private static function partOrZero(
        array $matches,
        string $group
    ): string {
        if (!\array_key_exists($group, $matches)) {
            return '.0';
        }

        if ('' === $matches[$group]) {
            return '.0';
        }

        return $matches[$group];
    }

    /**
     * @param array<int|string, string> $matches
     */
    private static function withModifier(
        string $version,
        array $matches
    ): NormalizedVersion {
        if (
            \array_key_exists('stability', $matches)
            && '' !== $matches['stability']
        ) {
            if ('stable' === $matches['stability']) {
                return NormalizedVersion::fromString($version);
            }

            $stabilityNumber = '';

            if (\array_key_exists('stabilityNumber', $matches)) {
                $stabilityNumber = \ltrim(
                    $matches['stabilityNumber'],
                    '.-',
                );
            }

            $version .= '-' . self::expandStability($matches['stability']) . $stabilityNumber;
        }

        if (
            \array_key_exists('dev', $matches)
            && '' !== $matches['dev']
        ) {
            $version .= '-dev';
        }

        return NormalizedVersion::fromString($version);
    }

    private static function expandStability(string $stability): string
    {
        $stability = \strtolower($stability);

        if ('a' === $stability) {
            return 'alpha';
        }

        if ('b' === $stability) {
            return 'beta';
        }

        if ('p' === $stability) {
            return 'patch';
        }

        if ('pl' === $stability) {
            return 'patch';
        }

        if ('rc' === $stability) {
            return 'RC';
        }

        return $stability;
    }

    /**
     * @param array<int|string, string> $matches
     */
    private static function normalizeNumericBranch(array $matches): NormalizedVersion
    {
        $version = '';

        $groups = [
            'major',
            'minor',
            'patch',
            'build',
        ];

        foreach ($groups as $group) {
            if (\array_key_exists($group, $matches)) {
                $version .= \str_replace(
                    [
                        '*',
                        'X',
                    ],
                    'x',
                    $matches[$group],
                );

                continue;
            }

            $version .= '.x';
        }

        $numericBranch = \str_replace(
            'x',
            '9999999',
            $version,
        );

        return NormalizedVersion::fromString($numericBranch . '-dev');
    }
}
