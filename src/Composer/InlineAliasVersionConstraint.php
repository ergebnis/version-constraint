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

final class InlineAliasVersionConstraint implements SingleVersionConstraint
{
    private string $value;
    private SingleVersionConstraint $aliased;
    private string $separator;
    private string $alias;

    private function __construct(
        string $value,
        SingleVersionConstraint $aliased,
        string $separator,
        string $alias
    ) {
        $this->value = $value;
        $this->aliased = $aliased;
        $this->separator = $separator;
        $this->alias = $alias;
    }

    /**
     * @throws InvalidInlineAliasVersionConstraint
     */
    public static function fromString(string $value): self
    {
        if (1 !== \preg_match(Pattern::INLINE_ALIAS, $value, $matches)) {
            throw InvalidInlineAliasVersionConstraint::notRecognizedByComposer($value);
        }

        try {
            $aliased = SingleVersionConstraintParser::parseWithoutInlineAlias($matches['aliased']);
        } catch (InvalidSingleVersionConstraint $invalidSingleVersionConstraint) {
            throw InvalidInlineAliasVersionConstraint::notRecognizedByComposer($value);
        }

        return new self(
            $value,
            $aliased,
            $matches['separator'],
            $matches['alias'],
        );
    }

    public function toString(): string
    {
        return $this->value;
    }

    public function aliased(): SingleVersionConstraint
    {
        return $this->aliased;
    }

    public function separator(): string
    {
        return $this->separator;
    }

    public function alias(): string
    {
        return $this->alias;
    }

    public function intervals(): Intervals
    {
        return IntervalsFactory::fromSingleVersionConstraint($this);
    }
}
