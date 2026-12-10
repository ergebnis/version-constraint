# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## Unreleased

For a full diff see [`dc5f5d1...main`][dc5f5d1...main].

### Added

- Added `Composer\TildeVersionRange` as a value object ([#2]), by [@localheinz]
- Added `Composer\Version` ([#336]), by [@localheinz]
- Added support for PHP 8.6 ([#488]), by [@localheinz]
- Added `Composer\AnyVersionConstraint` and `Composer\SingleVersionConstraint` ([#509]), by [@localheinz]
- Added `Composer\CaretVersionRange` ([#511]), by [@localheinz]
- Added `Composer\WildcardVersionRange` ([#512]), by [@localheinz]
- Added `Composer\ExactVersionConstraint` and `Composer\ComparisonOperator` ([#513]), by [@localheinz]
- Added `Composer\GreaterThanVersionRange` ([#514]), by [@localheinz]
- Added `Composer\GreaterThanOrEqualVersionRange` ([#515]), by [@localheinz]
- Added `Composer\NormalizedVersion` ([#526]), by [@localheinz]
- Added `Composer\LessThanVersionRange` ([#529]), by [@localheinz]
- Added `Composer\LessThanOrEqualVersionRange` ([#531]), by [@localheinz]
- Added `Composer\NotEqualVersionConstraint` ([#532]), by [@localheinz]
- Added `Composer\HyphenatedVersionRange` and `Composer\HyphenatedVersionRangeSeparator` ([#533]), by [@localheinz]
- Added `Composer\AndConstraint` and `Composer\AndSeparator` ([#534]), by [@localheinz]
- Added `Composer\Intervals::isSubsetOf()` and `equals()` methods to `Composer\Bound`, `Composer\BoundOperator`, `Composer\Branches`, and `Composer\NormalizedVersion` ([#537]), by [@localheinz]
- Added `Composer\AndConstraint::withSeparator()`, `Composer\AndConstraint::withSingleVersionConstraints()`, `Composer\OrConstraint::withAndConstraints()`, and `Composer\OrConstraint::withSeparator()` ([#538]), by [@localheinz]
- Added `Composer\TildeVersionRange::version()` ([#544]), by [@localheinz]
- Added `Composer\CommitReferenceVersionConstraint` and `Composer\CommitReference` ([#546]), by [@localheinz]
- Added `Composer\StabilityFlagVersionConstraint` and `Composer\StabilityFlag` ([#547]), by [@localheinz]
- Added `Composer\InlineAliasVersionConstraint`, `Composer\InlineAlias`, and `Composer\InlineAliasSeparator` ([#548]), by [@localheinz]
- Added `Composer\OrConstraint` and `Composer\OrSeparator` ([#552]), by [@localheinz]
- Added `Composer\Bound` and `Composer\BoundOperator` ([#561]), by [@localheinz]
- Added `Composer\NumericInterval` ([#562]), by [@localheinz]
- Added `Composer\Branch` and `Composer\Branches` ([#563]), by [@localheinz]
- Added `Composer\Intervals` and `Composer\NumericIntervals` ([#564]), by [@localheinz]
- Added `intervals()` to every version constraint ([#565]), by [@localheinz]
- Added `Composer\VersionConstraint` ([#568]), by [@localheinz]
- Added `Composer\VersionConstraintParser` and `Composer\RegularExpressionVersionConstraintParser` ([#570]), by [@localheinz]
- Added `Composer\Intervals::equals()` and `equals()` methods to `Composer\NumericInterval` and `Composer\NumericIntervals` ([#572]), by [@localheinz]
- Added `Composer\Version::withoutPrefix()` ([#573]), by [@localheinz]
- Added `Composer\HyphenatedVersionRange::withFrom()` and `Composer\HyphenatedVersionRange::withTo()` ([#574]), by [@localheinz]
- Added `Composer\WildcardVersionRange::withAsterisks()` ([#575]), by [@localheinz]
- Added `Composer\WildcardVersionRange::toTildeVersionRange()` ([#576]), by [@localheinz]
- Added `withVersion()` to `Composer\ExactVersionConstraint`, `Composer\GreaterThanOrEqualVersionRange`, `Composer\GreaterThanVersionRange`, `Composer\LessThanOrEqualVersionRange`, `Composer\LessThanVersionRange`, and `Composer\NotEqualVersionConstraint` ([#583]), by [@localheinz]
- Added `Composer\CaretVersionRange::withVersion()` and `Composer\TildeVersionRange::withVersion()` ([#584]), by [@localheinz]
- Added `Composer\WildcardVersionRange::withVersion()` ([#585]), by [@localheinz]
- Added `Composer\NumericVersion` ([#591]), by [@localheinz]
- Added `Composer\NumericVersion::withoutPrefix()` ([#595]), by [@localheinz]
- Added `Composer\AnyVersionConstraint::withAsterisks()` ([#599]), by [@localheinz]
- Added `Composer\AndConstraint::mostSpecificVersionConstraint()` and `Composer\OrConstraint::mostSpecificVersionConstraint()` ([#600]), by [@localheinz]
- Added `Composer\TildeVersionRange::toCaretVersionRange()` ([#601]), by [@localheinz]
- Added `Composer\StabilityFlagVersionConstraint::withStabilityFlag()` ([#602]), by [@localheinz]
- Added `Composer\StabilityFlagVersionConstraint::withConstraint()` ([#605]), by [@localheinz]
- Added `Composer\NumericVersionPrecision` and `Composer\NumericVersion::withPrecision()` ([#606]), by [@localheinz]
- Added `Composer\Version::isNumeric()`, `Composer\Version::isDate()`, `Composer\Version::isNumericBranch()`, `Composer\Version::isNamedBranch()`, and `Composer\Version::toNumericVersion()` ([#608]), by [@localheinz]
- Added `Composer\OrConstraint::withoutRedundantAndConstraints()` ([#617]), by [@localheinz]
- Added `Composer\Stability` and `Composer\StabilityFlag::toStability()` ([#618]), by [@localheinz]
- Added `Composer\Version::stability()` ([#619]), by [@localheinz]
- Added `Composer\Intervals::compare()` ([#620]), by [@localheinz]
- Added `Composer\OrConstraint::withSortedAndConstraints()` and `Composer\SortDirection` ([#621]), by [@localheinz]
- Added `Composer\AndConstraintPreference`, `Composer\InvalidAndConstraintPreference`, and `Composer\PreferSimplerAndConstraint` ([#624]), by [@localheinz]

### Changed

- Allowed installation on PHP 8.6 ([#435]), by [@localheinz]
- Allowed installation on PHP 8.7 ([#493]), by [@localheinz]

[dc5f5d1...main]: https://github.com/ergebnis/version-constraint/compare/dc5f5d1...main

[#2]: https://github.com/ergebnis/version-constraint/pull/2
[#336]: https://github.com/ergebnis/version-constraint/pull/336
[#435]: https://github.com/ergebnis/version-constraint/pull/435
[#488]: https://github.com/ergebnis/version-constraint/pull/488
[#493]: https://github.com/ergebnis/version-constraint/pull/493
[#509]: https://github.com/ergebnis/version-constraint/pull/509
[#511]: https://github.com/ergebnis/version-constraint/pull/511
[#512]: https://github.com/ergebnis/version-constraint/pull/512
[#513]: https://github.com/ergebnis/version-constraint/pull/513
[#514]: https://github.com/ergebnis/version-constraint/pull/514
[#515]: https://github.com/ergebnis/version-constraint/pull/515
[#526]: https://github.com/ergebnis/version-constraint/pull/526
[#529]: https://github.com/ergebnis/version-constraint/pull/529
[#531]: https://github.com/ergebnis/version-constraint/pull/531
[#532]: https://github.com/ergebnis/version-constraint/pull/532
[#533]: https://github.com/ergebnis/version-constraint/pull/533
[#534]: https://github.com/ergebnis/version-constraint/pull/534
[#537]: https://github.com/ergebnis/version-constraint/pull/537
[#538]: https://github.com/ergebnis/version-constraint/pull/538
[#544]: https://github.com/ergebnis/version-constraint/pull/544
[#546]: https://github.com/ergebnis/version-constraint/pull/546
[#547]: https://github.com/ergebnis/version-constraint/pull/547
[#548]: https://github.com/ergebnis/version-constraint/pull/548
[#552]: https://github.com/ergebnis/version-constraint/pull/552
[#561]: https://github.com/ergebnis/version-constraint/pull/561
[#562]: https://github.com/ergebnis/version-constraint/pull/562
[#563]: https://github.com/ergebnis/version-constraint/pull/563
[#564]: https://github.com/ergebnis/version-constraint/pull/564
[#565]: https://github.com/ergebnis/version-constraint/pull/565
[#568]: https://github.com/ergebnis/version-constraint/pull/568
[#570]: https://github.com/ergebnis/version-constraint/pull/570
[#572]: https://github.com/ergebnis/version-constraint/pull/572
[#573]: https://github.com/ergebnis/version-constraint/pull/573
[#574]: https://github.com/ergebnis/version-constraint/pull/574
[#575]: https://github.com/ergebnis/version-constraint/pull/575
[#576]: https://github.com/ergebnis/version-constraint/pull/576
[#583]: https://github.com/ergebnis/version-constraint/pull/583
[#584]: https://github.com/ergebnis/version-constraint/pull/584
[#585]: https://github.com/ergebnis/version-constraint/pull/585
[#591]: https://github.com/ergebnis/version-constraint/pull/591
[#595]: https://github.com/ergebnis/version-constraint/pull/595
[#599]: https://github.com/ergebnis/version-constraint/pull/599
[#600]: https://github.com/ergebnis/version-constraint/pull/600
[#601]: https://github.com/ergebnis/version-constraint/pull/601
[#602]: https://github.com/ergebnis/version-constraint/pull/602
[#605]: https://github.com/ergebnis/version-constraint/pull/605
[#606]: https://github.com/ergebnis/version-constraint/pull/606
[#608]: https://github.com/ergebnis/version-constraint/pull/608
[#617]: https://github.com/ergebnis/version-constraint/pull/617
[#618]: https://github.com/ergebnis/version-constraint/pull/618
[#619]: https://github.com/ergebnis/version-constraint/pull/619
[#620]: https://github.com/ergebnis/version-constraint/pull/620
[#621]: https://github.com/ergebnis/version-constraint/pull/621
[#624]: https://github.com/ergebnis/version-constraint/pull/624

[@localheinz]: https://github.com/localheinz
