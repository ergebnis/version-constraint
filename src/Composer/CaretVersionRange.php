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

final class CaretVersionRange implements SingleVersionConstraintWithVersion
{
    private string $value;
    private Version $version;

    private function __construct(
        string $value,
        Version $version
    ) {
        $this->value = $value;
        $this->version = $version;
    }

    /**
     * @throws InvalidCaretVersionRange
     */
    public static function fromString(string $value): self
    {
        if (1 !== \preg_match('{^\^(?P<version>' . Pattern::VERSION . ')$}i', $value, $matches)) {
            throw InvalidCaretVersionRange::notRecognizedByComposer($value);
        }

        if (
            "\n" === \substr($value, -1)
            && !self::hasStability($matches)
        ) {
            throw InvalidCaretVersionRange::notRecognizedByComposer($value);
        }

        try {
            $version = Version::fromString($matches['version']);
        } catch (InvalidVersion $invalidVersion) {
            throw InvalidCaretVersionRange::notRecognizedByComposer($value);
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

    public function version(): Version
    {
        return $this->version;
    }

    public function intervals(): Intervals
    {
        return IntervalsFactory::fromSingleVersionConstraint($this);
    }

    /**
     * @throws InvalidCaretVersionRange
     */
    public function withVersion(Version $version): self
    {
        $operator = \substr(
            $this->value,
            0,
            1,
        );

        $rest = \substr(
            $this->value,
            1 + \strlen($this->version->toString()),
        );

        return self::fromString($operator . $version->toString() . $rest);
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
