# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## Unreleased

For a full diff see [`dc5f5d1...main`][dc5f5d1...main].

### Added

- Added `Composer\TildeVersionRange` as a value object ([#2]), by [@localheinz]
- Added `Composer\Version` ([#336]), by [@localheinz]
- Added support for PHP 8.6 ([#488]), by [@localheinz]
- Added `Composer\SingleVersionConstraint` ([#509]), by [@localheinz]
- Added `Composer\AnyVersionConstraint` ([#511]), by [@localheinz]
- Added `Composer\CaretVersionRange` ([#512]), by [@localheinz]
- Added `Composer\WildcardVersionRange` ([#513]), by [@localheinz]
- Added `Composer\ExactVersionConstraint` ([#514]), by [@localheinz]
- Added `Composer\GreaterThanVersionRange` ([#515]), by [@localheinz]
- Added `Composer\NormalizedVersion` ([#526]), by [@localheinz]
- Added `Composer\GreaterThanOrEqualVersionRange` ([#529]), by [@localheinz]
- Added `Composer\LessThanVersionRange` ([#531]), by [@localheinz]
- Added `Composer\LessThanOrEqualVersionRange` ([#532]), by [@localheinz]
- Added `Composer\NotEqualVersionConstraint` ([#533]), by [@localheinz]
- Added `Composer\CommitReferenceVersionConstraint`, `Composer\HyphenatedVersionRange`, `Composer\InlineAliasVersionConstraint`, and `Composer\StabilityFlagVersionConstraint` ([#534]), by [@localheinz]
- Added `Composer\AndConstraint`, `Composer\OrConstraint`, and `Composer\VersionConstraint` ([#535]), by [@localheinz]
- Added `Composer\Bound`, `Composer\Branches`, `Composer\Interval`, and `Composer\Intervals`, and added `intervals()` to every version constraint ([#536]), by [@localheinz]
- Added `Composer\Intervals::isSubsetOf()` and `Composer\VersionConstraintComparator` ([#537]), by [@localheinz]
- Added methods that change version constraints, `Composer\Intervals::equals()`, and `Composer\SingleVersionConstraintWithVersion` ([#538]), by [@localheinz]
- Added `Composer\TildeVersionRange::version()` ([#544]), by [@localheinz]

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
[#535]: https://github.com/ergebnis/version-constraint/pull/535
[#536]: https://github.com/ergebnis/version-constraint/pull/536
[#537]: https://github.com/ergebnis/version-constraint/pull/537
[#538]: https://github.com/ergebnis/version-constraint/pull/538
[#544]: https://github.com/ergebnis/version-constraint/pull/544

[@localheinz]: https://github.com/localheinz
