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

final class WildcardVersionRange implements SingleVersionConstraint
{
    private ?Intervals $intervals = null;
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
     * @throws InvalidWildcardVersionRange
     */
    public static function fromString(string $value): self
    {
        try {
            $version = self::versionOf($value);
        } catch (InvalidVersion $invalidVersion) {
            throw InvalidWildcardVersionRange::notRecognizedByComposer($value);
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
        if (!$this->intervals instanceof Intervals) {
            $this->intervals = IntervalsFactory::fromSingleVersionConstraint($this);
        }

        return $this->intervals;
    }

    /**
     * @throws InvalidWildcardVersionRange
     */
    public function withVersion(Version $version): self
    {
        $value = \sprintf(
            '%s%s',
            $version->toString(),
            \substr(
                $this->value,
                \strlen($this->version->toString()),
            ),
        );

        try {
            $versionOfValue = self::versionOf($value);
        } catch (InvalidVersion $invalidVersion) {
            throw InvalidWildcardVersionRange::notRecognizedByComposer($value);
        }

        return new self(
            $value,
            $versionOfValue,
        );
    }

    /**
     * @throws InvalidWildcardVersionRange
     */
    public function withAsterisks(): self
    {
        $wildcard = \str_replace(
            [
                'x',
                'X',
            ],
            '*',
            \substr(
                $this->value,
                \strlen($this->version->toString()),
            ),
        );

        return self::fromString($this->version->toString() . $wildcard);
    }

    /**
     * @throws InvalidTildeVersionRange
     */
    public function toTildeVersionRange(): TildeVersionRange
    {
        return TildeVersionRange::fromString(\sprintf(
            '~%s.0',
            $this->version->toString(),
        ));
    }

    /**
     * @throws InvalidVersion
     */
    private static function versionOf(string $value): Version
    {
        if (1 !== \preg_match('{^(?P<version>v?\d++(?:\.\d++)?(?:\.\d++)?)(?:\.[xX*])++$}', $value, $matches)) {
            throw InvalidVersion::notRecognizedByComposer($value);
        }

        return Version::fromString($matches['version']);
    }
}
