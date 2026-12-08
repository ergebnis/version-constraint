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

final class TildeVersionRange implements SingleVersionConstraint
{
    private ?Intervals $intervals = null;
    private string $value;
    private NumericVersion $version;

    private function __construct(
        string $value,
        NumericVersion $version
    ) {
        $this->value = $value;
        $this->version = $version;
    }

    /**
     * @throws InvalidTildeVersionRange
     */
    public static function fromString(string $value): self
    {
        try {
            $version = self::versionOf($value);
        } catch (InvalidVersion $invalidVersion) {
            throw InvalidTildeVersionRange::notRecognizedByComposer($value);
        }

        return new self(
            $value,
            $version,
        );
    }

    public function toString(): string
    {
        return $this->value;
    }

    public function version(): NumericVersion
    {
        return $this->version;
    }

    public function intervals(): Intervals
    {
        if (!$this->intervals instanceof Intervals) {
            $this->intervals = IntervalsFactory::fromSingleVersionConstraint($this);
        }

        return $this->intervals;
    }

    public function toCaretVersionRange(): CaretVersionRange
    {
        return CaretVersionRange::fromString(\sprintf(
            '^%s',
            $this->version->toString(),
        ));
    }

    /**
     * @throws InvalidTildeVersionRange
     */
    public function withVersion(NumericVersion $numericVersion): self
    {
        $value = \sprintf(
            '~%s%s',
            $numericVersion->toString(),
            \substr(
                $this->value,
                1 + \strlen($this->version->toString()),
            ),
        );

        try {
            $versionOfValue = self::versionOf($value);
        } catch (InvalidVersion $invalidVersion) {
            throw InvalidTildeVersionRange::notRecognizedByComposer($value);
        }

        return new self(
            $value,
            $versionOfValue,
        );
    }

    /**
     * @throws InvalidVersion
     */
    private static function versionOf(string $value): NumericVersion
    {
        if (1 !== \preg_match('{^~(?P<version>' . Pattern::NUMERIC_VERSION . ')$}i', $value, $matches)) {
            throw InvalidVersion::notRecognizedByComposer($value);
        }

        if (
            "\n" === \substr($value, -1)
            && !self::hasStability($matches)
        ) {
            throw InvalidVersion::notRecognizedByComposer($value);
        }

        try {
            return NumericVersion::fromString($matches['version']);
        } catch (InvalidNumericVersion $invalidNumericVersion) {
            throw InvalidVersion::notRecognizedByComposer($value);
        }
    }

    /**
     * @param array<int|string, string> $matches
     */
    private static function hasStability(array $matches): bool
    {
        $indexes = [
            6,
            8,
            9,
        ];

        foreach ($indexes as $index) {
            if (
                \array_key_exists($index, $matches)
                && '' !== $matches[$index]
            ) {
                return true;
            }
        }

        return false;
    }
}
