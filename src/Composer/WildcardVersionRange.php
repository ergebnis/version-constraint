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

final class WildcardVersionRange implements SingleVersionConstraintWithVersion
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
     * @throws InvalidWildcardVersionRange
     */
    public static function fromString(string $value): self
    {
        if (1 !== \preg_match('{^(?P<version>v?\d++(?:\.\d++)?(?:\.\d++)?)(?:\.[xX*])++$}', $value, $matches)) {
            throw InvalidWildcardVersionRange::notRecognizedByComposer($value);
        }

        return new self(
            $value,
            Version::fromString($matches['version']),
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
     * @throws InvalidWildcardVersionRange
     */
    public function withVersion(Version $version): self
    {
        $wildcard = \substr(
            $this->value,
            \strlen($this->version->toString()),
        );

        return self::fromString($version->toString() . $wildcard);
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
        return TildeVersionRange::fromString('~' . $this->version->toString() . '.0');
    }
}
