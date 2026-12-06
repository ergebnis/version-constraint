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
    private ?Intervals $intervals = null;
    private string $value;
    private SingleVersionConstraint $aliased;
    private InlineAliasSeparator $separator;
    private InlineAlias $alias;

    private function __construct(
        string $value,
        SingleVersionConstraint $aliased,
        InlineAliasSeparator $separator,
        InlineAlias $alias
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
            InlineAliasSeparator::fromString($matches['separator']),
            InlineAlias::fromString($matches['alias']),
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

    public function separator(): InlineAliasSeparator
    {
        return $this->separator;
    }

    public function alias(): InlineAlias
    {
        return $this->alias;
    }

    public function intervals(): Intervals
    {
        if (!$this->intervals instanceof Intervals) {
            $this->intervals = IntervalsFactory::fromSingleVersionConstraint($this);
        }

        return $this->intervals;
    }
}
