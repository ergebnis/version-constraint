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

final class CommitReferenceVersionConstraint implements SingleVersionConstraint
{
    private SingleVersionConstraint $constraint;
    private string $commitReference;

    private function __construct(
        SingleVersionConstraint $constraint,
        string $commitReference
    ) {
        $this->constraint = $constraint;
        $this->commitReference = $commitReference;
    }

    /**
     * @throws InvalidCommitReferenceVersionConstraint
     */
    public static function fromString(string $value): self
    {
        if (1 === \preg_match(Pattern::INLINE_ALIAS, $value)) {
            throw InvalidCommitReferenceVersionConstraint::notRecognizedByComposer($value);
        }

        if (1 === \preg_match('{^([^,\s]*?)@(' . Pattern::STABILITIES . ')$}i', $value)) {
            throw InvalidCommitReferenceVersionConstraint::notRecognizedByComposer($value);
        }

        if (1 !== \preg_match(Pattern::COMMIT_REFERENCE, $value, $matches)) {
            throw InvalidCommitReferenceVersionConstraint::notRecognizedByComposer($value);
        }

        try {
            $constraint = SingleVersionConstraintParser::parseWithoutCommitReference($matches['constraint']);
        } catch (InvalidSingleVersionConstraint $invalidSingleVersionConstraint) {
            throw InvalidCommitReferenceVersionConstraint::notRecognizedByComposer($value);
        }

        return new self(
            $constraint,
            $matches['commitReference'],
        );
    }

    public function toString(): string
    {
        return $this->constraint->toString() . '#' . $this->commitReference;
    }

    public function constraint(): SingleVersionConstraint
    {
        return $this->constraint;
    }

    public function commitReference(): string
    {
        return $this->commitReference;
    }
}
