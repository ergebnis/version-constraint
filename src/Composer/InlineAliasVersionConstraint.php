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
    private const INLINE_ALIAS_VERSION_CONSTRAINT = '{^(?P<aliased>' . Pattern::OPERAND . '++)(?P<separator> ++as ++)(?P<alias>[^,\s]++)$}';
    private SingleVersionConstraint $aliased;
    private InlineAliasSeparator $separator;
    private InlineAlias $alias;

    private function __construct(
        SingleVersionConstraint $aliased,
        InlineAliasSeparator $separator,
        InlineAlias $alias
    ) {
        $this->aliased = $aliased;
        $this->separator = $separator;
        $this->alias = $alias;
    }

    /**
     * @throws InvalidInlineAliasVersionConstraint
     */
    public static function fromString(string $value): self
    {
        if (1 !== \preg_match(self::INLINE_ALIAS_VERSION_CONSTRAINT, $value, $matches)) {
            throw InvalidInlineAliasVersionConstraint::notRecognizedByComposer($value);
        }

        try {
            $aliased = SingleVersionConstraintParser::parseWithoutInlineAlias($matches['aliased']);
        } catch (InvalidSingleVersionConstraint $invalidSingleVersionConstraint) {
            throw InvalidInlineAliasVersionConstraint::notRecognizedByComposer($value);
        }

        return new self(
            $aliased,
            InlineAliasSeparator::fromString($matches['separator']),
            InlineAlias::fromString($matches['alias']),
        );
    }

    public function toString(): string
    {
        return \sprintf(
            '%s%s%s',
            $this->aliased->toString(),
            $this->separator->toString(),
            $this->alias->toString(),
        );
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
}
