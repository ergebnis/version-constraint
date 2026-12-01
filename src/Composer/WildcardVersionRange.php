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
        if (!$this->intervals instanceof Intervals) {
            $this->intervals = IntervalsFactory::fromSingleVersionConstraint($this);
        }

        return $this->intervals;
    }
}
