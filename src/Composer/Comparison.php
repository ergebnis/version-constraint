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
        if (1 !== \preg_match('{^(?P<operator><>|!=|>=?|<=?|==?)?(?P<whitespace>\s*)(?P<version>\S.*)$}s', $value, $matches)) {
            throw InvalidVersion::notRecognizedByComposer($value);
        }

        if (
            '' === $matches['operator']
            && '' !== $matches['whitespace']
        ) {
            throw InvalidVersion::notRecognizedByComposer($value);
        }

        return new self(
            $value,
            ComparisonOperator::fromString($matches['operator']),
            Version::fromString($matches['version']),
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
}
