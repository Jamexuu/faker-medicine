# Faker Medicine

[![Tests](https://github.com/Jamexuu/faker-medicine/actions/workflows/tests.yml/badge.svg)](https://github.com/Jamexuu/faker-medicine/actions/workflows/tests.yml)
[![Code Style](https://github.com/Jamexuu/faker-medicine/actions/workflows/lint.yml/badge.svg)](https://github.com/Jamexuu/faker-medicine/actions/workflows/lint.yml)
[![Latest Version on Packagist](https://img.shields.io/packagist/v/jamexuu/faker-medicine.svg?style=flat-square)](https://packagist.org/packages/jamexuu/faker-medicine)
[![PHP Version](https://img.shields.io/badge/php-%5E8.2-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![License: MIT](https://img.shields.io/badge/license-MIT-green.svg?style=flat-square)](LICENSE)

A framework-agnostic **FakerPHP provider** with zero-config **Laravel auto-discovery** for generating realistic, clinically coherent, and legally safe medicine & pharmacy inventory test data.

> **Disclaimer:** This package is intended strictly for **software development, testing, and database seeding**. It is **not** a clinical reference and must never be used for medical, diagnostic, or prescribing decisions.

## Why Faker Medicine?

Standard FakerPHP does not include pharmaceutical or pharmacy-inventory data out of the box. When seeding clinic, hospital, or pharmacy systems, random string generators produce unrealistic or contradictory combinations (such as *"Paracetamol Eye Drops 1000mL"*).

`jamexuu/faker-medicine` provides:

- **81 curated INN generic medicines** with **clinically coherent presentations** (matching dosage form, strength, route of administration, packaging, WHO ATC code, storage instruction, and OTC/Rx classification).
- **Legally safe fictional branding:** Real non-proprietary generic names (INNs) paired with **fictional brand names and manufacturers**, plus synthetic GS1 internal-use EAN-13 barcodes (`2xx` prefix) to avoid trademark or retail barcode collisions.
- **Pharmacy inventory helpers:** Batch/lot numbers, SKUs, valid/near-expiry/expired dates for testing expiry alerts, and unit prices.
- **Zero-config Laravel support:** Auto-discovered `ServiceProvider` hooks into both `fake()` and `$this->faker` inside Eloquent factories.

---

## Requirements

- PHP `^8.2`
- FakerPHP `^1.23`
- Laravel 10 / 11 / 12 / 13 *(optional — works standalone in pure PHP)*

---

## Installation

```bash
composer require --dev jamexuu/faker-medicine
```

In Laravel, the package is registered automatically via Composer package auto-discovery—no extra setup needed.

---

## Usage

### In a Laravel Factory (Coherent Record — Recommended)

Using `fake()->medicine()` guarantees that the generic name, dosage form, strength, route, packaging, category, ATC code, and prescription type all belong together:

```php
<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MedicineFactory extends Factory
{
    public function definition(): array
    {
        $medicine = fake()->medicine();

        return [
            'generic_name'      => $medicine['generic_name'],      // "Amoxicillin"
            'brand_name'        => $medicine['brand_name'],        // "Amoxigen"
            'display_name'      => $medicine['display_name'],      // "Amoxicillin 500mg Capsule"
            'dosage_form'       => $medicine['dosage_form'],       // "Capsule"
            'strength'          => $medicine['strength'],          // "500mg"
            'route'             => $medicine['route'],             // "Oral"
            'packaging'         => $medicine['packaging'],         // "Box of 100 Capsules"
            'category'          => $medicine['category'],          // "Antibiotic"
            'atc_code'          => $medicine['atc_code'],          // "J01CA04"
            'prescription_type' => $medicine['prescription_type'], // "Rx"
            'storage_condition' => $medicine['storage_condition'], // "Store below 25°C"
            'manufacturer'      => $medicine['manufacturer'],      // "MedCore Laboratories"
            'batch_number'      => $medicine['batch_number'],      // "LOT-2026-4821"
            'sku'               => $medicine['sku'],               // "MED-ABX-5042"
            'barcode'           => $medicine['barcode'],           // "2491038472915"
            'unit_price'        => $medicine['unit_price'],        // 124.50
            'expiry_date'       => $medicine['expiry_date'],       // DateTime (+3m to +3y)
        ];
    }

    public function nearExpiry(): static
    {
        return $this->state(fn () => [
            'expiry_date' => fake()->medicineExpiryDate('near_expiry'),
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn () => [
            'expiry_date' => fake()->medicineExpiryDate('expired'),
        ]);
    }

    public function otc(): static
    {
        return $this->state(fn () => fake()->medicine(['prescription_type' => 'OTC']));
    }
}
```

### Individual Faker Methods

```php
fake()->genericName();                    // "Paracetamol"
fake()->medicineBrandName();              // "Paracure"
fake()->medicineName();                   // "Paracetamol 500mg Tablet"
fake()->medicineName(false);              // "Paracetamol Tablet"
fake()->dosageForm();                     // "Film-Coated Tablet"
fake()->medicineStrength();               // "500mg"
fake()->routeOfAdministration();          // "Oral"
fake()->medicinePackaging();              // "Box of 100 Tablets"
fake()->drugCategory();                   // "Antibiotic"
fake()->atcCode();                        // "N02BE01"
fake()->prescriptionType();               // "OTC" or "Rx"
fake()->storageCondition();               // "Store below 25°C"
fake()->medicineManufacturer();           // "Solis BioPharma"
fake()->medicineBatchNumber();            // "LOT-2026-8492"
fake()->medicineBatchNumber('BATCH');     // "BATCH-2026-1034"
fake()->medicineSku();                    // "MED-KLP-3829"
fake()->medicineBarcode();                // "2049182736451" (valid internal EAN-13)
fake()->medicinePrice(5.0, 150.0);        // 42.75
fake()->medicineExpiryDate('valid');      // DateTime (+3 months to +3 years)
fake()->medicineExpiryDate('near_expiry');// DateTime (+1 day to +90 days)
fake()->medicineExpiryDate('expired');    // DateTime (-1 year to -1 day)
```

### Pure PHP (Without Laravel)

```php
<?php

use Faker\Factory;
use Jamexuu\FakerMedicine\MedicineProvider;

$faker = Factory::create();
$faker->addProvider(new MedicineProvider($faker));

$medicine = $faker->medicine();
```

### Supplying Custom Brands or Manufacturers

```php
$faker->addProvider(new MedicineProvider(
    generator: $faker,
    customBrands: ['CustomBrandA', 'CustomBrandB'],
    customManufacturers: ['My Demo Pharma Corp.'],
));
```

---

## Method Reference

| Method | Return Type | Description |
| --- | --- | --- |
| `genericName()` | `string` | Non-proprietary generic medicine name (INN) |
| `medicineBrandName(?string $stem = null)` | `string` | Fictional, trademark-safe brand name |
| `medicineName(bool $includeStrength = true)` | `string` | Coherent formatted display label (`Generic Strength Form`) |
| `dosageForm()` | `string` | Dosage form (`Tablet`, `Capsule`, `Syrup`, `Inhaler`, etc.) |
| `medicineStrength()` | `string` | Realistic dosage strength (`500mg`, `250mg/5mL`, `1%`, `1000 IU`) |
| `routeOfAdministration()` | `string` | Administration route (`Oral`, `Topical`, `Intravenous`, etc.) |
| `medicinePackaging()` | `string` | Packaging unit (`Box of 100 Tablets`, `Bottle of 60mL`, etc.) |
| `drugCategory()` | `string` | Therapeutic drug class (`Antibiotic`, `NSAID`, `Antihypertensive`, etc.) |
| `atcCode()` | `string` | WHO Anatomical Therapeutic Chemical (ATC) code |
| `prescriptionType()` | `string` | Dispensing type (`OTC` or `Rx`) |
| `storageCondition()` | `string` | Storage guideline (`Store below 25°C`, `Refrigerate at 2°C–8°C`, etc.) |
| `medicineManufacturer()` | `string` | Fictional pharmaceutical manufacturer |
| `medicineBatchNumber(string $prefix = 'LOT', ?int $year = null)` | `string` | Lot / batch code formatted as `{PREFIX}-{YYYY}-{####}` |
| `medicineSku()` | `string` | Inventory SKU formatted as `MED-XXX-####` |
| `medicineBarcode()` | `string` | Valid synthetic EAN-13 barcode using GS1 internal prefix (`2xx`) |
| `medicinePrice(float $min = 1.0, float $max = 250.0)` | `float` | Unit price rounded to 2 decimal places |
| `medicineExpiryDate(string $status = 'valid')` | `\DateTime` | Expiry date for `'valid'`, `'near_expiry'`, or `'expired'` inventory |
| `medicine(array $overrides = [])` | `array` | Complete clinically coherent medicine record (supports filtering by `prescription_type` or `category`) |

---

## Running Tests & Code Style

```bash
composer install
composer test
composer lint
composer analyse
```

To auto-format PHP files with Laravel Pint:

```bash
composer format
```

---

## Contributing

Contributions are welcome! Please read [CONTRIBUTING.md](CONTRIBUTING.md) and our [Code of Conduct](CODE_OF_CONDUCT.md) before submitting a pull request.

## Changelog

Please see [CHANGELOG.md](CHANGELOG.md) for a history of notable changes.

## Security

If you discover a security vulnerability, please review [SECURITY.md](SECURITY.md) for responsible disclosure instructions.

## License

Released under the [MIT License](LICENSE).
