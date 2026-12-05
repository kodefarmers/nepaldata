# Contributing to NepalData

Open an [issue](https://github.com/kodefarmers/nepaldata/issues) for a bug, API proposal, or data discrepancy. Include a minimal example and your PHP and Laravel versions for behavior reports. For data reports, include the exact source view, language, and location of the record, plus an authoritative reference if proposing a correction.

## Development setup

Use PHP 8.4 and Composer 2 for the standard development workflow:

```sh
composer install
composer test
composer analyse
composer global require 'laravel/pint:^1.32'
pint --test
```

Put Composer's global `vendor/bin` on `PATH` if needed (`composer global config bin-dir --absolute` shows the path). Run `pint` without `--test` to apply PSR-12 formatting. PHPStan checks the package source at maximum level against PHP 7.4. Pint and static analysis exclude the verbatim data files.

- `composer test:unit` runs the framework-independent API and data tests.
- `composer test:integration` runs the service provider and facade tests with Testbench.
- `XDEBUG_MODE=coverage composer test -- --coverage-filter src --coverage-text` produces a coverage report if Xdebug is installed.
- The [CI workflow](https://github.com/kodefarmers/nepaldata/blob/main/.github/workflows/ci.yml) describes how to select specific Testbench/PHPUnit versions and verify standalone installs. Its advisory allowances are scoped to legacy dependencies in isolated compatibility jobs; audits still report them.

Keep runtime code compatible with PHP 7.4, and cover public behavior in tests. The Composer lockfile is intentionally not tracked so CI and source installs can resolve the versions compatible with their PHP and Laravel targets.

Keep API or tooling changes separate from data corrections. A correction must account for both languages and any affected views, and include the cited evidence and an intentional update to the data integrity tests. Never refresh the fingerprints just to make an unrelated change pass.

Province and district IDs are part of the public API. Keep existing constant values when updating an approved spelling in the hierarchy, and update the exact-name mapping in `src/Internal/AdministrativeNames.php` for the affected language.
