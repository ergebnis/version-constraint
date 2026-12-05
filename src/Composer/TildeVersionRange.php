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
    private const VERSION = 'v?(\d++)(?:\.(\d++))?(?:\.(\d++))?(?:\.(\d++))?(?:[._-]?(?:(stable|beta|b|RC|alpha|a|patch|pl|p)((?:[.-]?\d+)*+)?)?([.-]?dev)?|\.([xX*][.-]?dev))(?:\+[^\s]+)?';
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
     * @throws InvalidTildeVersionRange
     */
    public static function fromString(string $value): self
    {
        if (1 !== \preg_match('{^~(?P<version>' . self::VERSION . ')$}i', $value, $matches)) {
            throw InvalidTildeVersionRange::notRecognizedByComposer($value);
        }

        try {
            $version = Version::fromString($matches['version']);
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

    public function version(): Version
    {
        return $this->version;
    }
}
