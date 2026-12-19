# version-constraint

[![Integrate](https://github.com/ergebnis/version-constraint/actions/workflows/integrate.yaml/badge.svg?branch=main)](https://github.com/ergebnis/version-constraint/actions/workflows/integrate.yaml)
[![Merge](https://github.com/ergebnis/version-constraint/actions/workflows/merge.yaml/badge.svg)](https://github.com/ergebnis/version-constraint/actions/workflows/merge.yaml)
[![Release](https://github.com/ergebnis/version-constraint/actions/workflows/release.yaml/badge.svg)](https://github.com/ergebnis/version-constraint/actions/workflows/release.yaml)
[![Renew](https://github.com/ergebnis/version-constraint/actions/workflows/renew.yaml/badge.svg)](https://github.com/ergebnis/version-constraint/actions/workflows/renew.yaml)

[![Code Coverage](https://codecov.io/gh/ergebnis/version-constraint/branch/main/graph/badge.svg)](https://codecov.io/gh/ergebnis/version-constraint)
[![Type Coverage](https://shepherd.dev/github/ergebnis/version-constraint/coverage.svg)](https://shepherd.dev/github/ergebnis/version-constraint)

[![Latest Stable Version](https://poser.pugx.org/ergebnis/version-constraint/v/stable)](https://packagist.org/packages/ergebnis/version-constraint)
[![Total Downloads](https://poser.pugx.org/ergebnis/version-constraint/downloads)](https://packagist.org/packages/ergebnis/version-constraint)
[![Monthly Downloads](https://poser.pugx.org/ergebnis/version-constraint/d/monthly)](https://packagist.org/packages/ergebnis/version-constraint)

This project provides a [`composer`](https://getcomposer.org) package with abstractions of version constraints.

## Installation

Run

```sh
composer require ergebnis/version-constraint
```

## Usage

### Versions

- [`Ergebnis\VersionConstraint\Composer\NormalizedVersion`](#composernormalizedversion)
- [`Ergebnis\VersionConstraint\Composer\Version`](#composerversion)

#### `Composer\Version`

##### Create a `Composer\Version` from a string

```php
<?php

declare(strict_types=1);

use Ergebnis\VersionConstraint;

$version = VersionConstraint\Composer\Version::fromString('v1.2-beta1');

echo $version->toString(); // v1.2-beta1
echo $version->toNormalizedVersion()->toString(); // 1.2.0.0-beta1
```

`Composer\Version::toNormalizedVersion()` returns a `Composer\NormalizedVersion`, which `compare()` orders the way `version_compare()` does, and which `Composer\Bound::version()` returns as well.

`Composer\Version::fromString()` accepts every version that [`composer/semver`](https://github.com/composer/semver) normalizes and that can appear in a version constraint, as well as branch names with a `-dev` suffix such as `main-dev`, which [`composer/semver`](https://github.com/composer/semver) reads as `dev-main` in version constraints, and throws a `Composer\InvalidVersion` for every other value. Surrounding whitespace, inline aliases (`1.0 as 1.0`), stability flags (`1.0@beta`), and `|`, `,` or whitespace where Composer splits a version constraint (`dev-a ^1.0`) are not part of a version.

##### Tell the kind of a `Composer\Version`

```php
<?php

declare(strict_types=1);

use Ergebnis\VersionConstraint;

$version = VersionConstraint\Composer\Version::fromString('1.x-dev');

var_dump($version->isNumeric()); // false
var_dump($version->isDate()); // false
var_dump($version->isNumericBranch()); // true
var_dump($version->isNamedBranch()); // false
```

Exactly one of these methods returns `true`, using the rules [`composer/semver`](https://github.com/composer/semver) normalizes by:

| Method | Examples |
| --- | --- |
| `Composer\Version::isNumeric()` | `'1.2.3'`, `'v1.2-beta1'`, `'1.2-dev'`, `'2023.12.31'` |
| `Composer\Version::isDate()` | `'20231231'`, `'2023-12-31'`, `'2023-12-31:10:30'` |
| `Composer\Version::isNumericBranch()` | `'1.x-dev'`, `'1.*-dev'`, `'v1.2.x-dev'` |
| `Composer\Version::isNamedBranch()` | `'dev-main'`, `'master'`, `'main-dev'` |

`Composer\Version::toNumericVersion()` returns a `Composer\NumericVersion` when `isNumeric()` returns `true`, and throws a `Composer\InvalidNumericVersion` otherwise. Use it to change the precision of the version that `Composer\ExactVersionConstraint` and the comparisons hold:

```php
<?php

declare(strict_types=1);

use Ergebnis\VersionConstraint;

$versionConstraint = VersionConstraint\Composer\GreaterThanOrEqualVersionRange::fromString('>=1.2.0');

$version = $versionConstraint->version();

if ($version->isNumeric()) {
    $versionConstraint = $versionConstraint->withVersion($version->toNumericVersion()->withPrecision(VersionConstraint\Composer\NumericVersionPrecision::minor())->toVersion());
}

echo $versionConstraint->toString(); // >=1.2
```

##### Tell the stability of a `Composer\Version`

```php
<?php

declare(strict_types=1);

use Ergebnis\VersionConstraint;

$version = VersionConstraint\Composer\Version::fromString('1.2.0-b1');

echo $version->stability()->toString(); // beta
```

`Composer\Version::stability()` returns the `Composer\Stability` of the normalized version, the way Composer determines the stability of a package version: `'dev'` for branches and versions with a `-dev` suffix, `'RC'`, `'beta'`, or `'alpha'` for versions with such a modifier, and `'stable'` otherwise, also for patch versions such as `'1.2.0-p1'`.

#### `Composer\NormalizedVersion`

##### Compare two `Composer\NormalizedVersion`s

```php
<?php

declare(strict_types=1);

use Ergebnis\VersionConstraint;

$one = VersionConstraint\Composer\Version::fromString('v1.2-beta1')->toNormalizedVersion();
$two = VersionConstraint\Composer\Version::fromString('1.2')->toNormalizedVersion();

echo $one->toString(); // 1.2.0.0-beta1
echo $one->compare($two); // -1
```

`Composer\NormalizedVersion::compare()` orders two normalized versions the way [`version_compare()`](https://www.php.net/manual/en/function.version-compare.php) does.

#### `Composer\Stability`

##### Compare two `Composer\Stability`s

```php
<?php

declare(strict_types=1);

use Ergebnis\VersionConstraint;

$one = VersionConstraint\Composer\Stability::fromString('rc');
$two = VersionConstraint\Composer\StabilityFlag::fromString('dev')->toStability();

echo $one->toString(); // RC
echo $one->compare($two); // -1
```

`Composer\Stability::compare()` orders two stabilities the way Composer does, from the most stable to the least stable: `stable`, `RC`, `beta`, `alpha`, `dev`. `Composer\Stability::fromString()` accepts a stability in any case, and `Composer\Stability::toString()` returns it in the case Composer uses.

### Version constraints

- [`Ergebnis\VersionConstraint\Composer\AndConstraint`](#composerversionconstraintparser)
- [`Ergebnis\VersionConstraint\Composer\AnyVersionConstraint`](#single-version-constraints)
- [`Ergebnis\VersionConstraint\Composer\CaretVersionRange`](#single-version-constraints)
- [`Ergebnis\VersionConstraint\Composer\CommitReferenceVersionConstraint`](#single-version-constraints)
- [`Ergebnis\VersionConstraint\Composer\ExactVersionConstraint`](#single-version-constraints)
- [`Ergebnis\VersionConstraint\Composer\GreaterThanOrEqualVersionRange`](#single-version-constraints)
- [`Ergebnis\VersionConstraint\Composer\GreaterThanVersionRange`](#single-version-constraints)
- [`Ergebnis\VersionConstraint\Composer\HyphenatedVersionRange`](#single-version-constraints)
- [`Ergebnis\VersionConstraint\Composer\InlineAliasVersionConstraint`](#single-version-constraints)
- [`Ergebnis\VersionConstraint\Composer\LessThanOrEqualVersionRange`](#single-version-constraints)
- [`Ergebnis\VersionConstraint\Composer\LessThanVersionRange`](#single-version-constraints)
- [`Ergebnis\VersionConstraint\Composer\NotEqualVersionConstraint`](#single-version-constraints)
- [`Ergebnis\VersionConstraint\Composer\OrConstraint`](#composerversionconstraintparser)
- [`Ergebnis\VersionConstraint\Composer\StabilityFlagVersionConstraint`](#single-version-constraints)
- [`Ergebnis\VersionConstraint\Composer\TildeVersionRange`](#single-version-constraints)
- [`Ergebnis\VersionConstraint\Composer\WildcardVersionRange`](#single-version-constraints)

#### `Composer\VersionConstraintParser`

##### Parse a version constraint

```php
<?php

declare(strict_types=1);

use Ergebnis\VersionConstraint;

$parser = new VersionConstraint\Composer\RegularExpressionVersionConstraintParser();

$orConstraint = $parser->parse(' >=1.0 <1.5 || ^2.0 ');

echo $orConstraint->toString(); // '>=1.0 <1.5 || ^2.0'

foreach ($orConstraint->andConstraints() as $andConstraint) {
    foreach ($andConstraint->singleVersionConstraints() as $singleVersionConstraint) {
        echo $singleVersionConstraint->toString(); // '>=1.0', then '<1.5', then '^2.0'
    }
}
```

`Composer\VersionConstraintParser` is an interface, and `Composer\RegularExpressionVersionConstraintParser` implements it. `parse()` accepts every version constraint that [`composer/semver`](https://github.com/composer/semver) accepts. Like Composer, it trims the value. It returns the most specific version constraint: a single version constraint such as `Composer\CaretVersionRange` for `'^2.0'`, a `Composer\AndConstraint` for `'>=1.0 <1.5'`, and a `Composer\OrConstraint` for `'>=1.0 <1.5 || ^2.0'`. `Composer\OrConstraint::mostSpecificVersionConstraint()` and `Composer\AndConstraint::mostSpecificVersionConstraint()` do the same for a constraint you already hold. Each returns the rest of the value as written from `toString()`. A `Composer\OrConstraint` holds the `Composer\AndConstraint`s separated by `||` or `|`, and a `Composer\AndConstraint` holds the single version constraints separated by spaces or commas, each with its separators as written.

#### Changing version constraints

Every object is immutable. The following methods return a new object, and everything they do not change prints as written:

| Method | Example | Covers the same versions |
| --- | --- | --- |
| `Composer\OrConstraint::withAndConstraints()`, `Composer\AndConstraint::withSingleVersionConstraints()` | keep the separators by position, and use `' \|\| '` or `' '` for new positions | when the new parts cover the same versions |
| `Composer\OrConstraint::withSeparator()`, `Composer\AndConstraint::withSeparator()` | use one separator at every position, `'>=4.0,<4.5\|^5.0'` becomes `'>=4.0 <4.5 \|\| ^5.0'` | always |
| `Composer\OrConstraint::withoutRedundantAndConstraints()` | drop every and-constraint whose versions another one covers with the same or a less stable stability, `'^1.0 \|\| ^1.2'` becomes `'^1.0'`, `'^1.0 \|\| ^1.0@dev'` becomes `'^1.0@dev'` | always |
| `Composer\OrConstraint::withSortedAndConstraints()` | with `Composer\SortDirection::ascending()`, `'dev-main \|\| ^5.0 \|\| ^4.0'` becomes `'^4.0 \|\| ^5.0 \|\| dev-main'` | always |
| `Composer\NumericVersion::withoutPrefix()`, `Composer\Version::withoutPrefix()` | `'v4.0'` becomes `'4.0'` | always |
| `Composer\NumericVersion::withPrecision()` | with `Composer\NumericVersionPrecision::minor()`, `'4.1.0'` becomes `'4.1'`, and `'4'` becomes `'4.0'`, while numeric branches such as `'1.x-dev'` and dates such as `'20231231'` stay as they are | depends on the version constraint that uses the version: `'^4.1.0'` and `'^4.1'` cover the same versions, `'~4.1.0'` and `'~4.1'` do not |
| `Composer\CaretVersionRange::withVersion()`, `Composer\TildeVersionRange::withVersion()` | `'^v4.0'` becomes `'^4.0'` | when the new version differs only in its `v` prefix |
| `withVersion()` on `Composer\ExactVersionConstraint`, `Composer\GreaterThanOrEqualVersionRange`, `Composer\GreaterThanVersionRange`, `Composer\LessThanOrEqualVersionRange`, `Composer\LessThanVersionRange`, `Composer\NotEqualVersionConstraint`, and `Composer\WildcardVersionRange` | `'>=v4.0'` becomes `'>=4.0'` | when the new version differs only in its `v` prefix |
| `Composer\HyphenatedVersionRange::withFrom()`, `withTo()` | `'v1.0 - v2.0'` becomes `'1.0 - 2.0'` | when the new version differs only in its `v` prefix |
| `Composer\AnyVersionConstraint::withAsterisks()` | `'x'` becomes `'*'` | always |
| `Composer\WildcardVersionRange::withAsterisks()` | `'4.x'` becomes `'4.*'` | always |
| `Composer\TildeVersionRange::toCaretVersionRange()` | `'~4.1'` becomes `'^4.1'` | when the version has no patch part, and no minor part with a major part of `0` |
| `Composer\WildcardVersionRange::toTildeVersionRange()` | `'4.1.*'` becomes `'~4.1.0'` | always |
| `Composer\StabilityFlagVersionConstraint::withConstraint()` | `'^4.0@dev'` becomes `'~4.0@dev'` | when the new constraint covers the same versions |
| `Composer\StabilityFlagVersionConstraint::withStabilityFlag()` | `'^4.0@beta'` becomes `'^4.0@dev'` | always, since Composer applies a stability flag to the package, not to the versions |

`Composer\OrConstraint::withSeparator()` takes a `Composer\OrSeparator`, and `Composer\AndConstraint::withSeparator()` takes a `Composer\AndSeparator`. `Composer\OrConstraint::withAndConstraints()` and `Composer\AndConstraint::withSingleVersionConstraints()` throw when called without arguments, or when the printed result would parse into a different number of operands. `Composer\OrConstraint::withoutRedundantAndConstraints()` compares the stability flags and the stabilities Composer infers from versions such as `'1.0.0-beta1'` separately, and keeps an and-constraint that would otherwise change the stability Composer allows for the package, so `'1.0.0-beta1 \|\| ^1.0'` stays as it is. Of several and-constraints that cover the same versions with the same stabilities, it keeps the one that `Composer\AndConstraintPreference::preferred()` returns when given all of them in written order, and throws a `Composer\InvalidAndConstraintPreference` when the preference returns an and-constraint that was not passed to it. It calls the preference once for each of these and-constraints, so the preference must return the same and-constraint whenever it is given the same and-constraints in the same order. `Composer\DefaultAndConstraintPreference` returns the and-constraint with the fewest single version constraints, of those the shortest, of those the one with the most `Composer\CaretVersionRange`s, and of those the first, so `'>=1.0 <2.0 \|\| ^1.0'` becomes `'^1.0'`. It keeps every and-constraint with an inline alias, since Composer reads the alias from it, so `'^1.0 \|\| 1.2.0 as 1.1.0'` stays as it is. `Composer\OrConstraint::withSortedAndConstraints()` orders the and-constraints in the given `Composer\SortDirection` by the versions they cover, as `Composer\Intervals::compare()` does, and those that cover the same versions by how they are written, and keeps the separators by position. `Composer\StabilityFlagVersionConstraint::withConstraint()` throws when Composer does not recognize the result, for example for a `Composer\HyphenatedVersionRange`, which contains spaces.

In every other case, compare the intervals to find out whether a changed version constraint covers the same versions as the original. For example, `'~4.1'` and `'~4.1.0'` have versions that normalize to the same version, but cover different versions:

```php
<?php

use Ergebnis\VersionConstraint;

$versionConstraint = VersionConstraint\Composer\TildeVersionRange::fromString('~4.1');

$changed = $versionConstraint->withVersion(VersionConstraint\Composer\NumericVersion::fromString('4.1.0'));

var_dump($changed->intervals()->equals($versionConstraint->intervals())); // false
```

#### Subset check and ordering

`Composer\Intervals::isSubsetOf()` returns whether one version constraint covers only versions that another one covers, with the same result as `Composer\Semver\Intervals::isSubsetOf()`:

```php
<?php

declare(strict_types=1);

use Ergebnis\VersionConstraint;

$parser = new VersionConstraint\Composer\RegularExpressionVersionConstraintParser();

$candidate = $parser->parse('^4.1');
$constraint = $parser->parse('^4.0');

var_dump($candidate->intervals()->isSubsetOf($constraint->intervals())); // true
```

`Composer\Intervals::equals()` returns whether two version constraints cover the same versions, for example `~4.1` and `^4.1`.

`Composer\Intervals::compare()` orders two version constraints by the versions they cover, first by their numeric intervals and then by their branches, and returns `0` exactly when `Composer\Intervals::equals()` returns `true`.

#### Intervals

Every version constraint, and every and-constraint, or-constraint, and single version constraint inside it, returns the versions it covers from `intervals()`, computed as [`composer/semver`](https://github.com/composer/semver) computes them in `Composer\Semver\Intervals::get()`:

```php
<?php

declare(strict_types=1);

use Ergebnis\VersionConstraint;

$parser = new VersionConstraint\Composer\RegularExpressionVersionConstraintParser();

$intervals = $parser->parse('^1.2 || ^2.0')->intervals();

foreach ($intervals->numericIntervals()->values() as $interval) {
    echo $interval->start()->operator()->toString() . ' ' . $interval->start()->version()->toString(); // >= 1.2.0.0-dev
    echo $interval->end()->operator()->toString() . ' ' . $interval->end()->version()->toString(); // < 3.0.0.0-dev
}

$branches = $intervals->branches();

var_dump($branches->values()); // []
var_dump($branches->isExclusive()); // false
```

`Composer\Branches` lists the branches a version constraint covers, or, when `isExclusive()` returns `true`, the branches it does not cover.

#### Single version constraints

Each class represents one kind of single version constraint that [`composer/semver`](https://github.com/composer/semver) supports:

| Class | Example |
| --- | --- |
| `Composer\AnyVersionConstraint` | `*` |
| `Composer\CaretVersionRange` | `^1.2` |
| `Composer\CommitReferenceVersionConstraint` | `dev-main#abc123` |
| `Composer\ExactVersionConstraint` | `1.2.3` |
| `Composer\GreaterThanOrEqualVersionRange` | `>=1.2` |
| `Composer\GreaterThanVersionRange` | `>1.2` |
| `Composer\HyphenatedVersionRange` | `1.0 - 2.0` |
| `Composer\InlineAliasVersionConstraint` | `dev-main as 1.0.x-dev` |
| `Composer\LessThanOrEqualVersionRange` | `<=1.2` |
| `Composer\LessThanVersionRange` | `<1.2` |
| `Composer\NotEqualVersionConstraint` | `!=1.2` |
| `Composer\StabilityFlagVersionConstraint` | `^1.0@beta` |
| `Composer\TildeVersionRange` | `~1.2` |
| `Composer\WildcardVersionRange` | `1.2.*` |

##### Create a single version constraint from a string

```php
<?php

declare(strict_types=1);

use Ergebnis\VersionConstraint;

$versionConstraint = VersionConstraint\Composer\GreaterThanOrEqualVersionRange::fromString('>= v1.2');

echo $versionConstraint->toString(); // >= v1.2
echo $versionConstraint->operator()->toString(); // >=
echo $versionConstraint->version()->toString(); // v1.2
```

`Composer\CommitReferenceVersionConstraint`, `Composer\InlineAliasVersionConstraint`, and `Composer\StabilityFlagVersionConstraint` wrap another single version constraint, which `constraint()` or `aliased()` returns.

`fromString()` returns the value as written from `toString()`, and throws an `Invalid*` exception from `Composer\` for a value that is not a single version constraint of that kind.

## Changelog

The maintainers of this project record notable changes to this project in a [changelog](CHANGELOG.md).

## Contributing

The maintainers of this project suggest following the [contribution guide](.github/CONTRIBUTING.md).

## Code of Conduct

The maintainers of this project ask contributors to follow the [code of conduct](https://github.com/ergebnis/.github/blob/main/CODE_OF_CONDUCT.md).

## General Support Policy

The maintainers of this project provide limited support.

## PHP Version Support Policy

This project currently supports the following PHP versions:

- [PHP 7.4](https://www.php.net/releases/#7.4.0) (has reached its end of life on November 28, 2022)
- [PHP 8.0](https://www.php.net/releases/#8.0.0) (has reached its end of life on November 26, 2023)
- [PHP 8.1](https://www.php.net/releases/#8.1.0) (has reached its end of life on December 31, 2025)
- [PHP 8.2](https://www.php.net/releases/#8.2.0)
- [PHP 8.3](https://www.php.net/releases/#8.3.0)
- [PHP 8.4](https://www.php.net/releases/#8.4.0)
- [PHP 8.5](https://www.php.net/releases/#8.5.0)
- [PHP 8.6](https://www.php.net/releases/#8.6.0)

The maintainers of this project _may_ allow installation on a PHP version as soon as they become aware of it, but do not support it before its initial release.

The maintainers of this project add support for a PHP version following its initial release and _may_ drop support for a PHP version when it has reached its [end of life](https://www.php.net/supported-versions.php).

## Security Policy

This project has a [security policy](.github/SECURITY.md).

## License

This project uses the [MIT license](LICENSE.md).

## Social

Follow [@localheinz](https://x.com/intent/follow?screen_name=localheinz) and [@ergebnis](https://x.com/intent/follow?screen_name=ergebnis) on X.
