# Changelog

All notable changes to `jamexuu/faker-medicine` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.1.1] - 2026-12-20

### Fixed
- Replaced form-specific `'tab'` brand suffix with `'nex'` and normalized camelCase brand stems (`Levothy`, `Colecal`, `Ocu`) to prevent mismatched brand names on creams, drops, and injectables.
- Made `medicine()` filtering on `prescription_type` and `category` case-insensitive and recomputed `display_name` when `generic_name`, `strength`, or `dosage_form` are overridden.
- Cached brand stems in `MedicineProvider::medicineBrandName()`, sanitized `medicineBatchNumber()` prefixes, rejected `NAN`/`INF` bounds in `medicinePrice()`, and attached `MedicineProvider` to already-resolved locale-scoped Faker instances in Laravel.

### Added
- Optional `$year` parameter on `medicineBatchNumber()`.
- PHPStan level 8 static analysis (`composer analyse`), `orchestra/testbench ^11.0` and `phpunit/phpunit ^12.0` dev support, dataset uniqueness tests, and hardened GitHub Actions workflows with `permissions: contents: read` and `--prefer-lowest` testing.

## [0.1.0] - 2026-12-15

### Added
- Initial curated dataset of 81 non-proprietary INN generic medicines with clinically coherent `(dosage_form, strength, route, packaging)` presentations, WHO ATC codes, storage instructions, and OTC/Rx classifications.
- Fictional, trademark-safe brand name generator and manufacturer pool, with optional custom brand/manufacturer constructor injection.
- Core `MedicineProvider` extending `Faker\Provider\Base` with individual attribute methods, pharmacy inventory helpers (`medicineBatchNumber`, `medicineSku`, GS1 internal `2xx` EAN-13 `medicineBarcode`, `medicinePrice`, `medicineExpiryDate` supporting `valid`, `near_expiry`, and `expired`), and coherent `medicine()` record generation.
- Zero-config Laravel package auto-discovery via `MedicineFakerServiceProvider` supporting Laravel 10, 11, 12, and 13.
- PHPUnit unit test suite and Orchestra Testbench Laravel integration tests.
- Open-source repository templates, CI workflows, code style configuration, and community documentation.
