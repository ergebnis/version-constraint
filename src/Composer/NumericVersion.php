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

final class NumericVersion
{
    private Version $version;

    private function __construct(Version $version)
    {
        $this->version = $version;
    }

    /**
     * @throws InvalidNumericVersion
     */
    public static function fromString(string $value): self
    {
        if (1 !== \preg_match('{^' . Pattern::NUMERIC_VERSION . '$}i', $value)) {
            throw InvalidNumericVersion::notRecognizedByComposer($value);
        }

        try {
            $version = Version::fromString($value);
        } catch (InvalidVersion $invalidVersion) {
            throw InvalidNumericVersion::notRecognizedByComposer($value);
        }

        return new self($version);
    }

    public function toString(): string
    {
        return $this->version->toString();
    }

    public function toVersion(): Version
    {
        return $this->version;
    }

    public function withPrecision(NumericVersionPrecision $numericVersionPrecision): self
    {
        if (!$this->version->isNumeric()) {
            return $this;
        }

        $value = $this->version->toString();

        $prefixLength = \strspn(
            $value,
            'vV',
        );

        $numbers = \rtrim(
            \substr(
                $value,
                $prefixLength,
                \strspn(
                    $value,
                    '.0123456789',
                    $prefixLength,
                ),
            ),
            '.',
        );

        $parts = \explode(
            '.',
            $numbers,
        );

        if (\count($parts) === $numericVersionPrecision->toInt()) {
            return $this;
        }

        $parts = \array_slice(
            \array_pad(
                $parts,
                $numericVersionPrecision->toInt(),
                '0',
            ),
            0,
            $numericVersionPrecision->toInt(),
        );

        return new self(Version::fromString(\sprintf(
            '%s%s%s',
            \substr(
                $value,
                0,
                $prefixLength,
            ),
            \implode(
                '.',
                $parts,
            ),
            \substr(
                $value,
                $prefixLength + \strlen($numbers),
            ),
        )));
    }

    public function withoutPrefix(): self
    {
        $version = $this->version->withoutPrefix();

        if ($version === $this->version) {
            return $this;
        }

        return new self($version);
    }
}
