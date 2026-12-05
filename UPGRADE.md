# Upgrading from NepalData v1 to v2

The Composer package name (`kodefarmers/nepaldata`), `KodeFarmers\NepalData` namespace, and Laravel facade import are unchanged. In Laravel, type-hint `KodeFarmers\NepalData\NepalData` for dependency injection. If you previously resolved `app('NepalData')`, use `app(\KodeFarmers\NepalData\NepalData::class)` instead.

## Keep the original array payloads

Call the new `raw()` accessor if your public responses, storage, or templates depend on exact v1 arrays. The table uses the Laravel facade; standalone callers can substitute `$data->raw()` from a `new NepalData()` instance.

| v1 | v2 |
| --- | --- |
| `NepalData::all()` / `NepalData::getAllData()` | `NepalData::raw()->all()` |
| `NepalData::all('nepali')` / `NepalData::all('devanagari')` / `NepalData::getAllDataInDevanagari()` | `NepalData::raw()->all(Language::NEPALI)` |
| `NepalData::provinces()` | `NepalData::raw()->provinces()` |
| `NepalData::districts()` | `NepalData::raw()->districts()` |
| `NepalData::with('districts')->provinces()` | `NepalData::raw()->provincesWithDistricts()` |
| `NepalData::with('localbodies')->districts()` | `NepalData::raw()->districtsWithLocalBodies()` |

English is the default. Replace `'english'` with `'en'` or `Language::ENGLISH`, and both `'nepali'` and `'devanagari'` with `'ne'` or `Language::NEPALI`. Unsupported values now throw `InvalidArgumentException`.

To reproduce `with('localbodies')->only('administrations')->districts()` without classification keys:

```php
use KodeFarmers\NepalData\Facades\NepalData;
use KodeFarmers\NepalData\Language;

$grouped = NepalData::raw()->districtsWithLocalBodies(Language::NEPALI);
$namesByDistrict = array_map(
    static fn (array $groups): array => array_merge(...array_values($groups)),
    $grouped
);
```

## Adopt query and relationship methods

`provinces()` and `districts()` now return queries. Call `all()` or `get()` on the query for entity objects, or `toArray()` for the new scalar row shape. Use the new `localLevels()` method for typed local levels. The former `with()` and `only()` flags are gone; each filter call returns an independent query.

```php
use KodeFarmers\NepalData\Entities\Province;
use KodeFarmers\NepalData\Facades\NepalData;

$province = NepalData::provinces()->findOrFail(Province::KOSHI);
$districts = $province->districts()->get();
$ruralMunicipalities = $province->localLevels()->ruralMunicipalities()->toArray();
```

The typed API follows the nested hierarchy and may return different spellings or ordering from the flat lists. The exact legacy data is still available through `raw()`. Use `Province` and `District` constants for stable package IDs across both languages. Local level IDs are specific to the language and snapshot; see [DATA.md](DATA.md).
