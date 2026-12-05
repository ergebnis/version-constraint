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

final class TildeVersionRange
{
    private const VERSION = 'v?(\d++)(?:\.(\d++))?(?:\.(\d++))?(?:\.(\d++))?(?:[._-]?(?:(stable|beta|b|RC|alpha|a|patch|pl|p)((?:[.-]?\d+)*+)?)?([.-]?dev)?|\.([xX*][.-]?dev))(?:\+[^\s]+)?';
    private string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    /**
     * @throws InvalidTildeVersionRange
     */
    public static function fromString(string $value): self
    {
        if (1 !== \preg_match('{^~(?P<version>' . self::VERSION . ')$}i', $value, $matches)) {
            throw InvalidTildeVersionRange::notRecognizedByComposer($value);
        }

        try {
            Version::fromString($matches['version']);
        } catch (InvalidVersion $invalidVersion) {
            throw InvalidTildeVersionRange::notRecognizedByComposer($value);
        }

        return new self($value);
    }

    public function toString(): string
    {
        return $this->value;
    }
}
