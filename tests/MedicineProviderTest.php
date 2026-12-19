<?php

declare(strict_types=1);

namespace Jamexuu\FakerMedicine\Tests;

use DateTime;
use Faker\Factory;
use Faker\Generator;
use InvalidArgumentException;
use Jamexuu\FakerMedicine\Data\MedicineDataset;
use Jamexuu\FakerMedicine\MedicineProvider;
use PHPUnit\Framework\TestCase;

final class MedicineProviderTest extends TestCase
{
    private Generator $faker;

    protected function setUp(): void
    {
        parent::setUp();

        $this->faker = Factory::create();
        $this->faker->addProvider(new MedicineProvider($this->faker));
    }

    public function test_dataset_entries_are_well_formed(): void
    {
        $count = count(MedicineDataset::MEDICINES);
        $this->assertGreaterThanOrEqual(50, $count);

        $generics = array_column(MedicineDataset::MEDICINES, 'generic');
        $atcs = array_column(MedicineDataset::MEDICINES, 'atc');
        $stems = array_column(MedicineDataset::MEDICINES, 'brand_stem');

        $this->assertCount($count, array_unique($generics), 'Duplicate generic names found in dataset.');
        $this->assertCount($count, array_unique($atcs), 'Duplicate ATC codes found in dataset.');
        $this->assertCount($count, array_unique($stems), 'Duplicate brand stems found in dataset.');
        $this->assertNotContains('tab', MedicineDataset::BRAND_SUFFIXES);

        foreach (MedicineDataset::MEDICINES as $entry) {
            $this->assertNotEmpty($entry['generic']);
            $this->assertMatchesRegularExpression('/^[A-Z][a-z]+$/', $entry['brand_stem']);
            $this->assertMatchesRegularExpression('/^[A-Z]\d{2}[A-Z]{2}(\d{2})?$/', $entry['atc']);
            $this->assertNotEmpty($entry['category']);
            $this->assertContains($entry['type'], MedicineDataset::PRESCRIPTION_TYPES);
            $this->assertContains($entry['storage'], MedicineDataset::STORAGE_CONDITIONS);
            $this->assertNotEmpty($entry['presentations']);

            foreach ($entry['presentations'] as $presentation) {
                $this->assertNotEmpty($presentation['form']);
                $this->assertNotEmpty($presentation['strength']);
                $this->assertNotEmpty($presentation['route']);
                $this->assertNotEmpty($presentation['packaging']);
            }
        }
    }

    public function test_individual_attribute_methods_return_valid_values(): void
    {
        $generics = array_column(MedicineDataset::MEDICINES, 'generic');
        $atcs = array_column(MedicineDataset::MEDICINES, 'atc');
        $categories = array_column(MedicineDataset::MEDICINES, 'category');

        $this->assertContains($this->faker->genericName(), $generics);
        $this->assertNotEmpty($this->faker->medicineBrandName());
        $this->assertNotEmpty($this->faker->dosageForm());
        $this->assertNotEmpty($this->faker->medicineStrength());
        $this->assertNotEmpty($this->faker->routeOfAdministration());
        $this->assertNotEmpty($this->faker->medicinePackaging());
        $this->assertContains($this->faker->drugCategory(), $categories);
        $this->assertContains($this->faker->atcCode(), $atcs);
        $this->assertContains($this->faker->prescriptionType(), MedicineDataset::PRESCRIPTION_TYPES);
        $this->assertContains($this->faker->storageCondition(), MedicineDataset::STORAGE_CONDITIONS);
        $this->assertContains($this->faker->medicineManufacturer(), MedicineDataset::MANUFACTURERS);
    }

    public function test_medicine_batch_number_format(): void
    {
        $year = date('Y');

        $this->assertMatchesRegularExpression(
            "/^LOT-{$year}-\d{4}$/",
            $this->faker->medicineBatchNumber()
        );

        $this->assertMatchesRegularExpression(
            "/^RXB-{$year}-\d{4}$/",
            $this->faker->medicineBatchNumber('rxb')
        );

        $this->assertMatchesRegularExpression(
            "/^LOT1A-{$year}-\d{4}$/",
            $this->faker->medicineBatchNumber('lot 1/a')
        );

        $this->assertMatchesRegularExpression(
            "/^LOT-{$year}-\d{4}$/",
            $this->faker->medicineBatchNumber('   ')
        );

        $this->assertMatchesRegularExpression(
            '/^BATCH-2025-\d{4}$/',
            $this->faker->medicineBatchNumber('batch', 2025)
        );

        $this->expectException(InvalidArgumentException::class);
        $this->faker->medicineBatchNumber('LOT', 1800);
    }

    public function test_medicine_sku_format(): void
    {
        $this->assertMatchesRegularExpression('/^MED-[A-Z]{3}-\d{4}$/', $this->faker->medicineSku());
    }

    public function test_medicine_barcode_is_valid_internal_ean13(): void
    {
        for ($n = 0; $n < 20; $n++) {
            $barcode = $this->faker->medicineBarcode();

            $this->assertMatchesRegularExpression('/^2\d{12}$/', $barcode);

            // Validate GS1 EAN-13 check digit
            $sum = 0;
            for ($i = 0; $i < 12; $i++) {
                $digit = (int) $barcode[$i];
                $sum += ($i % 2 === 0) ? $digit : ($digit * 3);
            }

            $expectedCheckDigit = (10 - ($sum % 10)) % 10;
            $this->assertSame($expectedCheckDigit, (int) $barcode[12]);
        }
    }

    public function test_medicine_price_respects_bounds_and_rejects_invalid_range(): void
    {
        for ($i = 0; $i < 20; $i++) {
            $price = $this->faker->medicinePrice(10.0, 50.0);
            $this->assertGreaterThanOrEqual(10.0, $price);
            $this->assertLessThanOrEqual(50.0, $price);
        }

        $this->expectException(InvalidArgumentException::class);
        $this->faker->medicinePrice(100.0, 10.0);
    }

    public function test_medicine_price_rejects_non_finite_bounds(): void
    {
        try {
            $this->faker->medicinePrice(NAN, 10.0);
            $this->fail('Expected InvalidArgumentException for NAN min.');
        } catch (InvalidArgumentException) {
            $this->addToAssertionCount(1);
        }

        $this->expectException(InvalidArgumentException::class);
        $this->faker->medicinePrice(1.0, INF);
    }

    public function test_medicine_expiry_date_statuses(): void
    {
        $now = new DateTime();

        $valid = $this->faker->medicineExpiryDate('valid');
        $this->assertGreaterThan((clone $now)->modify('+2 months'), $valid);
        $this->assertLessThanOrEqual((clone $now)->modify('+3 years +1 day'), $valid);

        $nearExpiry = $this->faker->medicineExpiryDate('near_expiry');
        $this->assertGreaterThan($now, $nearExpiry);
        $this->assertLessThanOrEqual((clone $now)->modify('+91 days'), $nearExpiry);

        $expired = $this->faker->medicineExpiryDate('expired');
        $this->assertLessThan($now, $expired);
        $this->assertGreaterThanOrEqual((clone $now)->modify('-1 year -1 day'), $expired);

        $this->expectException(InvalidArgumentException::class);
        $this->faker->medicineExpiryDate('unknown');
    }

    public function test_medicine_name_formats(): void
    {
        $withStrength = $this->faker->medicineName(true);
        $withoutStrength = $this->faker->medicineName(false);

        $this->assertNotEmpty($withStrength);
        $this->assertNotEmpty($withoutStrength);
        $this->assertGreaterThanOrEqual(3, count(explode(' ', $withStrength)));
        $this->assertGreaterThanOrEqual(2, count(explode(' ', $withoutStrength)));
    }

    public function test_medicine_returns_clinically_coherent_records(): void
    {
        $indexed = [];
        foreach (MedicineDataset::MEDICINES as $entry) {
            $indexed[$entry['generic']] = $entry;
        }

        for ($i = 0; $i < 50; $i++) {
            $record = $this->faker->medicine();

            $this->assertArrayHasKey($record['generic_name'], $indexed);
            $source = $indexed[$record['generic_name']];

            $this->assertSame($source['category'], $record['category']);
            $this->assertSame($source['atc'], $record['atc_code']);
            $this->assertSame($source['type'], $record['prescription_type']);
            $this->assertSame($source['storage'], $record['storage_condition']);
            $this->assertStringStartsWith($source['brand_stem'], $record['brand_name']);
            $this->assertInstanceOf(DateTime::class, $record['expiry_date']);

            $matchedPresentation = false;
            foreach ($source['presentations'] as $presentation) {
                if (
                    $presentation['form'] === $record['dosage_form']
                    && $presentation['strength'] === $record['strength']
                    && $presentation['route'] === $record['route']
                    && $presentation['packaging'] === $record['packaging']
                ) {
                    $matchedPresentation = true;
                    break;
                }
            }

            $this->assertTrue(
                $matchedPresentation,
                sprintf(
                    'Mismatched presentation for %s: %s %s (%s)',
                    $record['generic_name'],
                    $record['strength'],
                    $record['dosage_form'],
                    $record['route']
                )
            );
        }
    }

    public function test_medicine_supports_filtering_and_custom_overrides(): void
    {
        for ($i = 0; $i < 15; $i++) {
            $otc = $this->faker->medicine(['prescription_type' => 'otc']);
            $this->assertSame('OTC', $otc['prescription_type']);

            $antibiotic = $this->faker->medicine(['category' => 'antibiotic']);
            $this->assertSame('Antibiotic', $antibiotic['category']);
        }

        $custom = $this->faker->medicine([
            'generic_name' => 'Amoxicillin',
            'strength' => '1000mg',
            'dosage_form' => 'Tablet',
            'unit_price' => 49.99,
            'stock_quantity' => 120,
        ]);

        $this->assertSame('Amoxicillin 1000mg Tablet', $custom['display_name']);
        $this->assertSame(49.99, $custom['unit_price']);
        $this->assertSame(120, $custom['stock_quantity']);

        $explicitDisplay = $this->faker->medicine([
            'strength' => '1000mg',
            'display_name' => 'Custom Display Label',
        ]);

        $this->assertSame('Custom Display Label', $explicitDisplay['display_name']);
    }

    public function test_deterministic_seeding(): void
    {
        $fakerA = Factory::create();
        $fakerA->addProvider(new MedicineProvider($fakerA));
        $fakerA->seed(12345);

        $firstRun = [
            $fakerA->genericName(),
            $fakerA->medicineBrandName(),
            $fakerA->medicineSku(),
            $fakerA->medicineBarcode(),
        ];

        $fakerB = Factory::create();
        $fakerB->addProvider(new MedicineProvider($fakerB));
        $fakerB->seed(12345);

        $secondRun = [
            $fakerB->genericName(),
            $fakerB->medicineBrandName(),
            $fakerB->medicineSku(),
            $fakerB->medicineBarcode(),
        ];

        $this->assertSame($firstRun, $secondRun);
    }

    public function test_custom_brands_and_manufacturers_injection(): void
    {
        $customBrands = ['AlphaCure', 'BetaRel'];
        $customManufacturers = ['Custom Labs Inc.'];

        $faker = Factory::create();
        $faker->addProvider(new MedicineProvider($faker, $customBrands, $customManufacturers));

        for ($i = 0; $i < 10; $i++) {
            $this->assertContains($faker->medicineBrandName(), $customBrands);
            $this->assertContains($faker->medicineBrandName('   '), $customBrands);
            $this->assertStringStartsWith('Para', $faker->medicineBrandName('Para'));
            $this->assertContains($faker->medicineManufacturer(), $customManufacturers);

            $record = $faker->medicine();
            $this->assertContains($record['brand_name'], $customBrands);
            $this->assertContains($record['manufacturer'], $customManufacturers);
        }
    }

    public function test_brand_name_handles_empty_stem_gracefully(): void
    {
        $brand = $this->faker->medicineBrandName('');

        $this->assertMatchesRegularExpression('/^[A-Z][a-z]+$/', $brand);
    }
}
