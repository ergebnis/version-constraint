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
    private CommitReference $commitReference;

    private function __construct(
        SingleVersionConstraint $constraint,
        CommitReference $commitReference
    ) {
        $this->constraint = $constraint;
        $this->commitReference = $commitReference;
    }

    /**
     * @throws InvalidCommitReferenceVersionConstraint
     */
    public static function fromString(string $value): self
    {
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

        try {
            $commitReference = CommitReference::fromString($matches['commitReference']);
        } catch (InvalidCommitReference $invalidCommitReference) {
            throw InvalidCommitReferenceVersionConstraint::notRecognizedByComposer($value);
        }

        return new self(
            $constraint,
            $commitReference,
        );
    }

    public function toString(): string
    {
        return \sprintf(
            '%s#%s',
            $this->constraint->toString(),
            $this->commitReference->toString(),
        );
    }

    public function constraint(): SingleVersionConstraint
    {
        return $this->constraint;
    }

    public function commitReference(): CommitReference
    {
        return $this->commitReference;
    }
}
