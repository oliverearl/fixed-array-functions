# Changelog

All notable changes to `fixed-array-functions` will be documented in this file.

## v3.2.0 - 2026-12-28

### Version 3.2.0 - PHP 8.6 Support

This release adds support for PHP 8.6 and fixes several bugs. It is tested on PHP 8.4, 8.5 and 8.6 with both Laravel 12 and 13.

#### ⚠️ Check before upgrading

`avg()` / `average()` now ignore null and non-numeric values, as documented. Results can change if your data contains them:

```php
fixedArray([10, null, 20])->avg();    // Before: 10, now: 15
fixedArray([null, 'foo'])->avg();     // Before: 0, now: null
```
When averaging by property name, items without that property are skipped rather than counted as zero.

#### 🐛 Bug Fixes

- **String keys** - `fromArray()`, `fromCollection()` and `fixedArray()` now reindex data containing string keys instead of throwing an `InvalidArgumentException`. Fixed arrays only support integer keys, so the string keys are not kept.
- **Facade alias** - The automatically registered `FixedArray` alias now points to the correct class.
- **README** - The fluent interface example has been corrected.

#### 📝 Known issue

On PHP 8.6, Laravel 12 itself triggers `spl_object_hash()` deprecation notices. Laravel 13 is unaffected.

#### 🚀 Upgrading

```bash
composer update petrobolos/fixed-array-functions
```
### What's Changed

* Bump dependabot/fetch-metadata from 2.5.0 to 3.0.0 by @dependabot\[bot\] in https://github.com/oliverearl/fixed-array-functions/pull/37
* Bump dependabot/fetch-metadata from 3.0.0 to 3.1.0 by @dependabot\[bot\] in https://github.com/oliverearl/fixed-array-functions/pull/38
* Bump actions/checkout from 6 to 7 by @dependabot\[bot\] in https://github.com/oliverearl/fixed-array-functions/pull/39
* Add PHP 8.6 support and fix string keys, averages and facade alias by @oliverearl in https://github.com/oliverearl/fixed-array-functions/pull/40

**Full Changelog**: https://github.com/oliverearl/fixed-array-functions/compare/v3.1.0...v3.2.0

## v3.1.0 - 2026-03-18

### 🎉 Version 3.1.0 - Collection Parity Release

We're excited to announce **Fixed Array Functions v3.1.0**, bringing **23 new methods** for full Laravel Collection parity! This release adds essential aggregation, conditional, and transformation methods while maintaining 100% backward compatibility.


---

### ✨ What's New

#### Aggregation Methods

Make data analysis a breeze with new aggregate functions:

- **`isEmpty()` / `isNotEmpty()`** - Check if your array has data
- **`reduce()`** - Reduce array to a single value with a callback
- **`sum()`** - Sum numeric values (supports property names!)
- **`avg()` / `average()`** - Calculate averages
- **`min()` / `max()`** - Find minimum and maximum values

```php
$orders = fixedArray($orderArray);
$total = $orders->sum('amount');          // Sum by property
$average = $orders->avg('price');         // Average by property
$isEmpty = $orders->isEmpty();            // Quick empty check

```
#### Conditional Methods

Add powerful conditional logic to your chains:

- **`every()` / `all()`** - Check if all items pass a test
- **`some()`** - Check if at least one item passes a test
- **`when()` / `unless()`** - Conditional transformations

```php
$data = fixedArray([2, 4, 6, 8])
    ->when($shouldDouble, fn($arr) => $arr->map(fn($v) => $v * 2))
    ->unless($skipSort, fn($arr) => $arr->sort());

$allEven = $data->every(fn($v) => $v % 2 === 0);  // true
$hasLarge = $data->some(fn($v) => $v > 5);        // true

```
#### Transformation Methods

Transform and extract data like a pro:

- **`reject()`** - Filter out items that pass the test (opposite of filter)
- **`partition()`** - Split array into two groups based on a condition
- **`pluck()`** - Extract values from a specific property
- **`join()` / `implode()`** - Join array elements with a string
- **`keys()` / `values()`** - Get all keys or values

```php
// Split valid/invalid records
[$valid, $invalid] = fixedArray($records)
    ->partition(fn($r) => $r->isValid())
    ->toArray();

// Extract and process
$names = fixedArray($users)
    ->pluck('name')
    ->join(', ');  // "Alice, Bob, Charlie"

```
#### Utility Methods

Enhance your workflows with:

- **`tap()`** - Execute a callback and return the array (great for debugging)
- **`pipe()`** - Pass the array through a callback and return the result

```php
$result = fixedArray($data)
    ->tap(fn($arr) => logger()->info('Processing', ['count' => $arr->count()]))
    ->map(fn($v) => $v * 2)
    ->pipe(fn($arr) => $arr->sum());  // Returns the sum

```

---

### 🐛 Bug Fixes

#### Critical: filter() Now Passes Key to Callback

The `filter()` method now correctly passes both `$value` and `$key` to callbacks, matching Laravel Collection behavior:

```php
// Before: Only $value was passed ❌
$filtered = $array->filter(fn($value) => $value > 5);

// Now: Both $value and $key are passed ✅
$filtered = $array->filter(fn($value, $key) => $value > 5 && $key < 10);

```
This enhances functionality without breaking existing code (the `$key` parameter is optional).

#### Performance Improvements

- **`filter()`** now iterates directly over SplFixedArray (no array conversions)
- **Aggregate methods** work without intermediate array allocations
- **`join()`** has improved type safety for null and non-scalar values


---

### 📚 Documentation

This release includes comprehensive open-source governance:

- **[CONTRIBUTING.md](CONTRIBUTING.md)** - Contribution guidelines, dev setup, and coding standards
- **[SECURITY.md](SECURITY.md)** - Security policy and vulnerability reporting
- **GitHub Issue Templates** - Structured bug reports and feature requests
- **Pull Request Template** - Comprehensive PR checklist

Plus an enhanced README with:

- Performance guidance (when to use SplFixedArray)
- Real-world usage examples
- Complete method reference (70+ methods!)


---

### 📊 By The Numbers

- **23 new methods** (bringing total to 70+)
- **290 tests** with 100% code coverage
- **PHPStan Level 9** (strictest) - zero errors
- **Fully backward compatible** - safe upgrade from 3.0.0


---

### 🚀 Upgrade Guide

#### From 3.0.x

Simply update your `composer.json`:

```bash
composer update petrobolos/fixed-array-functions

```
**No breaking changes!** All existing code will continue to work. The `filter()` enhancement is backward compatible (the key parameter is optional)

### What's Changed (Autogenerated notes)

* Bump dependabot/fetch-metadata from 2.4.0 to 2.5.0 by @dependabot\[bot\] in https://github.com/oliverearl/fixed-array-functions/pull/33
* Bump ramsey/composer-install from 3 to 4 by @dependabot\[bot\] in https://github.com/oliverearl/fixed-array-functions/pull/34
* Add Laravel 13 Support by @oliverearl in https://github.com/oliverearl/fixed-array-functions/pull/35
* v3.1.0 Improvements and new features by @oliverearl in https://github.com/oliverearl/fixed-array-functions/pull/36

**Full Changelog**: https://github.com/oliverearl/fixed-array-functions/compare/v3.0.0...v3.1.0

## v3.0.0 - 2025-12-09

### What's Changed

* Bump stefanzweifel/git-auto-commit-action from 5 to 6 by @dependabot\[bot\] in https://github.com/oliverearl/fixed-array-functions/pull/27
* Bump aglipanci/laravel-pint-action from 2.5 to 2.6 by @dependabot\[bot\] in https://github.com/oliverearl/fixed-array-functions/pull/28
* Bump actions/checkout from 4 to 5 by @dependabot\[bot\] in https://github.com/oliverearl/fixed-array-functions/pull/29
* Bump stefanzweifel/git-auto-commit-action from 6 to 7 by @dependabot\[bot\] in https://github.com/oliverearl/fixed-array-functions/pull/31
* Bump actions/checkout from 5 to 6 by @dependabot\[bot\] in https://github.com/oliverearl/fixed-array-functions/pull/32
* Version 3.0.0 by @oliverearl in https://github.com/oliverearl/fixed-array-functions/pull/30

**Full Changelog**: https://github.com/oliverearl/fixed-array-functions/compare/v2.1.2...v3.0.0

## v2.1.2 - 2025-05-13

### What's Changed

* Bump dependabot/fetch-metadata from 2.3.0 to 2.4.0 by @dependabot in https://github.com/oliverearl/fixed-array-functions/pull/26

**Full Changelog**: https://github.com/oliverearl/fixed-array-functions/compare/v2.1.1...v2.1.2

## v2.1.1 - 2025-03-22

### What's Changed

* Update orchestra/testbench requirement from ^9.0.0 to ^10.1.0 by @dependabot in https://github.com/oliverearl/fixed-array-functions/pull/25

**Full Changelog**: https://github.com/oliverearl/fixed-array-functions/compare/v2.1.0...v2.1.1

## v2.1.0 - 2025-03-05

### What's Changed

* Bump aglipanci/laravel-pint-action from 2.4 to 2.5 by @dependabot in https://github.com/oliverearl/fixed-array-functions/pull/23
* Laravel 12 Support by @oliverearl in https://github.com/oliverearl/fixed-array-functions/pull/24

**Full Changelog**: https://github.com/oliverearl/fixed-array-functions/compare/v2.0.1...v2.1.0

## v2.0.1 - 2025-01-28

### What's Changed

* Bump dependabot/fetch-metadata from 2.2.0 to 2.3.0 by @dependabot in https://github.com/oliverearl/fixed-array-functions/pull/22

**Full Changelog**: https://github.com/oliverearl/fixed-array-functions/compare/v2.0.0...v2.0.1

## v2.0.0 - 2024-12-14

### Breaking Changes

This drops support for versions of PHP below 8.3, and versions of Laravel below 11.

#### What's Changed

* v2 by @oliverearl in https://github.com/oliverearl/fixed-array-functions/pull/21

**Full Changelog**: https://github.com/oliverearl/fixed-array-functions/compare/v1.2.6...v2.0.0

## v1.2.6 - 2024-12-14

### What's Changed

* Bump dependabot/fetch-metadata from 1.4.0 to 1.5.1 by @dependabot in https://github.com/oliverearl/fixed-array-functions/pull/15
* Bump dependabot/fetch-metadata from 1.5.1 to 1.6.0 by @dependabot in https://github.com/oliverearl/fixed-array-functions/pull/16
* Bump actions/checkout from 3 to 4 by @dependabot in https://github.com/oliverearl/fixed-array-functions/pull/17
* Bump ramsey/composer-install from 2 to 3 by @dependabot in https://github.com/oliverearl/fixed-array-functions/pull/20
* Bump dependabot/fetch-metadata from 1.6.0 to 2.2.0 by @dependabot in https://github.com/oliverearl/fixed-array-functions/pull/19
* Bump stefanzweifel/git-auto-commit-action from 4 to 5 by @dependabot in https://github.com/oliverearl/fixed-array-functions/pull/18

**Full Changelog**: https://github.com/oliverearl/fixed-array-functions/compare/v.1.2.5...v1.2.6

## v1.2.5 - 2023-04-28

### What's Changed

- docs: Update README with new badges. by @oliverearl in https://github.com/petrobolos/fixed-array-functions/pull/13
- Bump dependabot/fetch-metadata from 1.3.6 to 1.4.0 by @dependabot in https://github.com/petrobolos/fixed-array-functions/pull/14

**Full Changelog**: https://github.com/petrobolos/fixed-array-functions/compare/v1.2.4...v.1.2.5

## v1.2.4 - 2023-01-30

### What's Changed

- Bump dependabot/fetch-metadata from 1.3.5 to 1.3.6 by @dependabot in https://github.com/petrobolos/fixed-array-functions/pull/12

**Full Changelog**: https://github.com/petrobolos/fixed-array-functions/compare/v1.2.3...v1.2.4

## v1.2.3 - 2022-11-21

### What's Changed

- Bump ramsey/composer-install from 1 to 2 by @dependabot in https://github.com/petrobolos/fixed-array-functions/pull/11

**Full Changelog**: https://github.com/petrobolos/fixed-array-functions/compare/v.1.2.2...v1.2.3

## v.1.2.2 - 2022-11-11

### What's Changed

- Bump dependabot/fetch-metadata from 1.3.4 to 1.3.5 by @dependabot in https://github.com/petrobolos/fixed-array-functions/pull/10

**Full Changelog**: https://github.com/petrobolos/fixed-array-functions/compare/v1.2.1...v.1.2.2

## v1.2.1 - 2022-10-07

### What's Changed

- test: Add a test for the fluent interface. by @oliverearl in https://github.com/petrobolos/fixed-array-functions/pull/8
- Bump dependabot/fetch-metadata from 1.3.3 to 1.3.4 by @dependabot in https://github.com/petrobolos/fixed-array-functions/pull/9

**Full Changelog**: https://github.com/petrobolos/fixed-array-functions/compare/v1.2.0...v1.2.1

## v1.1.0 - 2022-07-27

### What's Changed

- Bump dependabot/fetch-metadata from 1.3.1 to 1.3.3 by @dependabot in https://github.com/petrobolos/fixed-array-functions/pull/2
- Feat/first class methods by @oliverearl in https://github.com/petrobolos/fixed-array-functions/pull/3

### New Contributors

- @dependabot made their first contribution in https://github.com/petrobolos/fixed-array-functions/pull/2

**Full Changelog**: https://github.com/petrobolos/fixed-array-functions/compare/v1.0.0...v1.1.0

## Initial version - v1.0.0 - 2022-05-05

First release of this package. More to come, including backported support.

## What's Changed

- Extend CI to previous versions of Laravel and PHP. by @oliverearl in https://github.com/petrobolos/fixed-array-functions/pull/1

## New Contributors

- @oliverearl made their first contribution in https://github.com/petrobolos/fixed-array-functions/pull/1

**Full Changelog**: https://github.com/petrobolos/fixed-array-functions/commits/v1.0.0
