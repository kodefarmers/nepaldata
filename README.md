# NepalData

[![Latest Version on Packagist](https://img.shields.io/packagist/v/kodefarmers/nepaldata?style=for-the-badge)](https://packagist.org/packages/kodefarmers/nepaldata)
[![PHP Version](https://img.shields.io/packagist/php-v/kodefarmers/nepaldata?style=for-the-badge)](https://packagist.org/packages/kodefarmers/nepaldata)
[![CI](https://img.shields.io/github/actions/workflow/status/kodefarmers/nepaldata/ci.yml?branch=main&label=CI&style=for-the-badge)](https://github.com/kodefarmers/nepaldata/actions/workflows/ci.yml)
[![Total Downloads](https://img.shields.io/packagist/dt/kodefarmers/nepaldata?style=for-the-badge)](https://packagist.org/packages/kodefarmers/nepaldata)

![NepalData Banner](https://raw.githubusercontent.com/kodefarmers/nepaldata/refs/heads/main/assets/nepaldata-github-preview.png?v=2)

NepalData provides Nepal's provinces, districts, and local levels in English and Nepali. The bundled snapshot includes 7 provinces, 77 districts, and 721 local levels per language, covering metropolitan cities, sub-metropolitan cities, municipalities, and rural municipalities. These counts describe the [bundled data](DATA.md), not the current official registry.

After installation, NepalData works offline in standalone PHP and Laravel. It needs no database, configuration, or PHP packages at runtime.

[Installation](#installation) · [Compatibility](#php-and-laravel-compatibility) · [API reference](#public-api) · [Original arrays](#original-arrays) · [Upgrading from v1](UPGRADE.md)

## Installation

To install the published 2.x release, run this in your project with Composer 2:

```sh
composer require "kodefarmers/nepaldata:^2.0"
```

### Standalone PHP

Save this as a PHP file beside your project's `vendor/` directory:

```php
<?php

declare(strict_types=1);

use KodeFarmers\NepalData\Entities\District;
use KodeFarmers\NepalData\Entities\Province;
use KodeFarmers\NepalData\Language;
use KodeFarmers\NepalData\NepalData;

require __DIR__ . '/vendor/autoload.php';

$data = new NepalData();

$karnali = $data->provinces()->findOrFail(Province::KARNALI);
$districtNames = $karnali->districts()->orderByName()->names();
echo implode(', ', $districtNames), PHP_EOL;

$kaski = $data->districts(Language::NEPALI)->findOrFail(District::KASKI);
$ruralMunicipalities = $kaski->localLevels()->ruralMunicipalities()->get(); // list<LocalLevel>
```

### Laravel

Laravel discovers the service provider and registers the core as a shared container service. Import `KodeFarmers\NepalData\Facades\NepalData` for facade calls:

```php
use KodeFarmers\NepalData\Entities\District;
use KodeFarmers\NepalData\Facades\NepalData as Nepal;

$kathmandu = Nepal::districts()->findOrFail(District::KATHMANDU);
$levels = $kathmandu->localLevels();
$records = collect($levels->get()); // Collection of LocalLevel objects
$names = collect($levels->toArray())->pluck('name'); // Collection of names
```

For dependency injection, type-hint `KodeFarmers\NepalData\NepalData` in a controller or route. For example, in `routes/web.php`:

```php
use Illuminate\Support\Facades\Route;
use KodeFarmers\NepalData\NepalData;

Route::get('/provinces', static fn (NepalData $data): array => $data->provinces()->toArray());
```

If package discovery is disabled, add `\KodeFarmers\NepalData\NepalDataServiceProvider::class` to your application's provider list. In a default Laravel 11 or later installation, use `bootstrap/providers.php`. In Laravel 8 through 10, use the `providers` list in `config/app.php`.

## PHP and Laravel compatibility

The core requires PHP 7.4 through 8.6 and the JSON extension. The table lists the combinations tested for v2.0.0 and covered by the CI matrix. Testbench and PHPUnit are development dependencies; Composer does not install them or Laravel when you require NepalData in a standalone project.

| PHP | Standalone verified | Laravel / Testbench / PHPUnit                        |
| --- | ------------------- | ---------------------------------------------------- |
| 7.4 | Yes                 | 8 / 6 / 9                                            |
| 8.0 | Yes                 | 8 / 6 / 9; 9 / 7 / 9                                 |
| 8.1 | Yes                 | 8 / 6 / 9; 9 / 7 / 9; 10 / 8 / 10                    |
| 8.2 | Yes                 | 9 / 7 / 9; 10 / 8 / 10; 11 / 9 / 11; 12 / 10 / 11    |
| 8.3 | Yes                 | 10 / 8 / 10; 11 / 9 / 11; 12 / 10 / 12; 13 / 11 / 12 |
| 8.4 | Yes                 | 11 / 9 / 11; 12 / 10 / 12; 13 / 11 / 12              |
| 8.5 | Yes                 | 12 / 10 / 12; 13 / 11 / 12                           |
| 8.6 | Yes                 | 13 / 11 / 12                                         |

Tests use installable patch releases of the listed major versions. Laravel 9 on PHP 8.0 requires PHP 8.0.2 or later. The Laravel 8 through 11 CI jobs allow specific dependency versions that Composer would otherwise block because of security advisories. These exceptions apply only to the test jobs; consumer projects keep their own Composer security policy.

PHP 8.6 with Laravel 12 passed the assertions but emitted a deprecation from Laravel's container, so it is outside the verified matrix. Compatibility is unverified for the other unlisted pairs.

## Public API

In the following examples, `$data` is a standalone instance or the core service injected by Laravel. The facade exposes the same entry points.

### Choose a dataset and language

| On `NepalData` or the Laravel facade | Returns                             |
| ------------------------------------ | ----------------------------------- |
| `provinces($language = 'en')`        | `ProvinceQuery`                     |
| `districts($language = 'en')`        | `DistrictQuery`                     |
| `localLevels($language = 'en')`      | `LocalLevelQuery`                   |
| `raw()`                              | `RawData`, the original array views |

Queries default to English. Pass `Language::NEPALI` (`'ne'`) or `Language::ENGLISH` (`'en'`) to select a language. Related records use the same language.

### Use named IDs

All seven provinces have constants on [`Province`](src/Entities/Province.php): `KOSHI`, `MADHESH`, `BAGMATI`, `GANDAKI`, `LUMBINI`, `KARNALI`, and `SUDURPASHCHIM`. All 77 districts have constants on [`District`](src/Entities/District.php), including `KASKI`, `KATHMANDU`, and `TAPLEJUNG`. Import the entity class and use IDE autocomplete to find a constant.

Constants are stable NepalData integer IDs. The same constant identifies the same province or district in English and Nepali, even when the source spellings differ. Use a province constant in `whereProvince()` and a district constant in `whereDistrict()`. Province IDs and district IDs are scoped to their own datasets.

Local level IDs are one-based positions in the selected language's snapshot and have no cross-language mapping. None of the IDs are official administrative codes.

### Methods on all queries

`T` is `Province`, `District`, or `LocalLevel`, depending on the dataset.

| Method                              | Behavior                                                                                      |
| ----------------------------------- | --------------------------------------------------------------------------------------------- |
| `all()` / `get()`                   | Returns a zero-indexed `list<T>` for the current query.                                       |
| `first()`                           | Returns the first `T` or `null`.                                                              |
| `find(int $id)`                     | Returns the matching `T` in the current query or `null`.                                      |
| `findOrFail(int $id)`               | Returns the matching `T` or throws `OutOfBoundsException` if absent.                          |
| `whereId(int $id, int ...$moreIds)` | Keeps records matching any supplied ID, in the current query's order.                         |
| `whereName(string $name)`           | Keeps every exact name match.                                                                 |
| `findByName(string $name)`          | Returns one exact match or `null`; throws `DomainException` if several remain.                |
| `search(string $term)`              | Keeps records whose name contains the term.                                                   |
| `filter(callable $predicate)`       | Passes each current record to a callback; return `true` to keep it.                           |
| `orderByName()`                     | Sorts ascending with ASCII case folding and bytewise UTF-8 comparison; ties use ascending ID. |
| `count()` / `count($query)`         | Returns the number of matches.                                                                |
| `ids()`                             | Returns a zero-indexed `list<int>` of matching IDs.                                           |
| `names()`                           | Returns a zero-indexed `list<string>` of matching names. Repeated names are retained.         |
| `toArray()`                         | Returns a list of scalar record arrays.                                                       |
| `jsonSerialize()`                   | Returns the same scalar row list as `toArray()`.                                              |
| `json_encode($query)`               | Encodes the scalar row list as JSON.                                                          |

Filters and sorting return a new query. Records start in nested source order. `orderByName()` changes that order, and further filters preserve it. Searches and exact lookups ignore ASCII letter case and compare the source spelling as written. They do not transliterate, normalize Unicode, or search the other language.

### Administrative filters

| Method                                                    | Available on                     | Matches                                                          |
| --------------------------------------------------------- | -------------------------------- | ---------------------------------------------------------------- |
| `whereProvince(int $provinceId, int ...$moreProvinceIds)` | District and local level queries | Records in any supplied province                                 |
| `whereDistrict(int $districtId, int ...$moreDistrictIds)` | Local level queries              | Records in any supplied district                                 |
| `whereType(string $type, string ...$moreTypes)`           | Local level queries              | Records matching any supplied `LocalLevelType` constant          |
| `municipalities()`                                        | Local level queries              | Metropolitan cities, sub-metropolitan cities, and municipalities |
| `ruralMunicipalities()`                                   | Local level queries              | Rural municipalities                                             |

Pass multiple values to one call to match **any** of them. Chain calls to require **all** of the filters. Repeating a value in a filter does not duplicate the results.

```php
use KodeFarmers\NepalData\Entities\District;
use KodeFarmers\NepalData\Entities\LocalLevel;
use KodeFarmers\NepalData\Entities\Province;

$ruralNames = $data->localLevels()
    ->whereDistrict(District::KASKI, District::HUMLA)
    ->ruralMunicipalities()
    ->orderByName()
    ->names();

// Find matching districts in either province, then narrow by name.
$districts = $data->districts()
    ->whereProvince(Province::GANDAKI, Province::KARNALI)
    ->search('pur')
    ->get();

$districtNames = $data->districts()->whereId(District::KASKI, District::HUMLA)->names();

// A custom combination: Pokhara or Annapurna within Kaski.
$selected = $data->localLevels()
    ->whereDistrict(District::KASKI)
    ->filter(static fn (LocalLevel $level): bool => in_array($level->name(), ['Pokhara', 'Annapurna'], true))
    ->toArray();

// The name "Madi" is shared by several local levels; scope the exact lookup.
$madi = $data->localLevels()->whereDistrict(District::CHITWAN)->findByName('Madi');
```

```php
use KodeFarmers\NepalData\Language;
use KodeFarmers\NepalData\LocalLevelType;

$cityNames = $data->localLevels()
    ->whereType(LocalLevelType::METROPOLITAN_CITY, LocalLevelType::SUB_METROPOLITAN_CITY)
    ->names();

$nepaliNames = $data->localLevels(Language::NEPALI)->search('फुङ')->names();
```

### Missing records and invalid input

| Situation                                                                                            | Result                                                                             |
| ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- |
| `find()` or `findByName()` has no match                                                              | `null`                                                                             |
| `findOrFail()` has no match                                                                          | `OutOfBoundsException`                                                             |
| Several records match `findByName()`                                                                 | `DomainException`; add a filter or use `whereName()` to keep every match           |
| No records satisfy the filters                                                                       | `get()`, `ids()`, and `names()` return `[]`; `count()` is `0`; `first()` is `null` |
| An ID is below 1, a language or type is unsupported, or a name/search term is blank or invalid UTF-8 | `InvalidArgumentException`                                                         |
| An argument has the wrong PHP type in a strict caller                                                | `TypeError`                                                                        |

Lookups only consider the current selection. A district in a different province, for example, is a miss even when that district exists elsewhere in the catalog. An unknown positive ID matches nothing, but it does not cancel other matches in a filter that accepts multiple IDs.

### Entities and relationships

All records expose `id(): int`, `name(): string`, `language(): string`, and `toArray(): array`. Records are read-only, and changing a returned array does not change the bundled data or later results.

| Entity       | Additional methods                                                                                                                | Additional fields in `toArray()`                   |
| ------------ | --------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------- |
| `Province`   | `districts(): DistrictQuery`, `localLevels(): LocalLevelQuery`                                                                    | -                                                  |
| `District`   | `province(): Province`, `provinceId(): int`, `localLevels(): LocalLevelQuery`                                                     | `province_id`                                      |
| `LocalLevel` | `district(): District`, `districtId(): int`, `province(): Province`, `provinceId(): int`, `type(): string`, `typeLabel(): string` | `province_id`, `district_id`, `type`, `type_label` |

The common scalar fields are `id`, `name`, and `language`. IDs are integers; names, language codes, types, and type labels are strings. Both records and queries implement `JsonSerializable`. Relationships are accessed explicitly; serialization does not include nested entities.

```php
use KodeFarmers\NepalData\Entities\District;

$district = $data->districts()->findOrFail(District::KASKI);
$provinceName = $district->province()->name();
$districtRow = $district->toArray();
$json = json_encode($district->localLevels(), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
```

| Constant on `LocalLevelType` | `type()` value          | Original `typeLabel()` (English / Nepali) |
| ---------------------------- | ----------------------- | ----------------------------------------- |
| `METROPOLITAN_CITY`          | `metropolitan_city`     | `Ma.Na.Pa.` / `म.न.पा.`                   |
| `SUB_METROPOLITAN_CITY`      | `sub_metropolitan_city` | `Upa.Ma.` / `उप-म.`                       |
| `MUNICIPALITY`               | `municipality`          | `Na.Pa.` / `न.पा.`                        |
| `RURAL_MUNICIPALITY`         | `rural_municipality`    | `Ga.Pa.` / `गा.पा.`                       |

## Original arrays

Use `raw()` when you need the exact v1 array shape. Each of its methods accepts the same optional language and returns the original keys, values, and order.

```php
use KodeFarmers\NepalData\Language;

$englishHierarchy = $data->raw()->all();
$nepaliDistrictNames = $data->raw()->districts(Language::NEPALI);
```

| Method                       | Array shape                                                                         |
| ---------------------------- | ----------------------------------------------------------------------------------- |
| `all()`                      | Province name -> district name -> classification label -> list of local level names |
| `provinces()`                | List of province names                                                              |
| `districts()`                | List of district names                                                              |
| `provincesWithDistricts()`   | Province name -> list of district names                                             |
| `districtsWithLocalBodies()` | District name -> classification label -> list of local level names                  |

The query API uses the nested `all()` data for names and relationships. See [Data sources and limitations](DATA.md) for differences between the original views and [Upgrading from v1](UPGRADE.md) for exact migration examples.

## Testing and contributing

From a source checkout, use PHP 8.4 and Composer 2 to run the development checks:

```sh
composer install
composer test              # Unit and Laravel suites
composer test:unit         # Framework-independent tests
composer test:integration  # Laravel/Testbench tests
composer analyse
```

See [CONTRIBUTING.md](CONTRIBUTING.md) for Pint setup, standalone verification, and data changes. Release changes are recorded in [CHANGELOG.md](CHANGELOG.md).

NepalData is licensed under the [MIT License](LICENSE).
