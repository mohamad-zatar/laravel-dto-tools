# Changelog

All notable changes to this package are documented in this file.

## [2.0.0] - 2026-12-04

### Changed

- Requires PHP 8.3+ and Laravel 12 or 13. Support for Laravel 9 and 10 is dropped.
- `make:dto` always generates a `final readonly` class. The separate pre-PHP 8.2 stub is removed.
- Upgraded `eventsauce/object-hydrator` from `^0.4.3` to `^1.8`.
- The `Hydrator` facade now resolves `HydratorContract`, so a custom binding of the contract is used by the facade as well.
- Added `illuminate/console` as a dependency, since the make command extends its `GeneratorCommand`.

### Fixed

- On PHP 8.4 and 8.5, `make:dto` generated the non-readonly stub because the version check only matched 8.2 and 8.3.
- The `Hydrator` alias was registered under the key `0` instead of `Hydrator`, because `extra.laravel.aliases` was a list instead of a name-to-class map.
- The README examples used a `parameters:` named argument; the argument is `properties:`.

## [1.0.0] - 2024-08-23

- Initial release.
