# Changelog

## 2.0.0

### Added

- First-class standalone PHP API, with optional Laravel auto-discovery, facade, and class-based dependency injection.
- Typed province, district, and local-level records; independent query filters, exact lookups, search, sorting, relationships, and serialization.
- Stable named IDs for all provinces and districts in both languages. Select multiple IDs, provinces, districts, or classifications in one filter, use a custom predicate, or retrieve just the matching IDs or names.
- Explicit English and Nepali views and `raw()` access to all five original datasets.
- Verification on PHP 7.4 through 8.6, Laravel compatibility testing, and CI checks for style, static analysis, and data integrity.

### Breaking changes

- `provinces()` and `districts()` return queries. The former root `all()`, `getAllData*()`, `with()`, and `only()` APIs are replaced by `raw()` and typed relationship methods.
- Language inputs are `'en'` and `'ne'`. The Laravel container uses the core class as its binding key.
- The typed API uses the nested hierarchy's names and ordering. The original views remain unchanged and available as arrays.

See [UPGRADE.md](UPGRADE.md) for migration examples.
