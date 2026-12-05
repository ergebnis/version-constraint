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
    private string $separator;
    private string $alias;

    private function __construct(
        SingleVersionConstraint $aliased,
        string $separator,
        string $alias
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
            $matches['separator'],
            $matches['alias'],
        );
    }

    public function toString(): string
    {
        return $this->aliased->toString() . $this->separator . $this->alias;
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
}
