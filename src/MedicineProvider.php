<?php

declare(strict_types=1);

namespace Jamexuu\FakerMedicine;

use DateTime;
use Faker\Generator;
use Faker\Provider\Base;
use InvalidArgumentException;
use Jamexuu\FakerMedicine\Data\MedicineDataset;

/**
 * FakerPHP provider for generating realistic, legally safe medicine and pharmacy test data.
 *
 * Notice: For development, testing, and database seeding only. Not for medical or clinical use.
 */
class MedicineProvider extends Base
{
    /** @var list<string>|null */
    private static ?array $dosageFormsCache = null;

    /** @var list<string>|null */
    private static ?array $strengthsCache = null;

    /** @var list<string>|null */
    private static ?array $routesCache = null;

    /** @var list<string>|null */
    private static ?array $packagingCache = null;

    /** @var list<string>|null */
    private static ?array $categoriesCache = null;

    /** @var list<string>|null */
    private static ?array $atcCodesCache = null;

    /**
     * @param list<string> $customBrands        Optional custom brand names to override fictional brand generation.
     * @param list<string> $customManufacturers Optional custom manufacturer names to override fictional manufacturers.
     */
    public function __construct(
        Generator $generator,
        private readonly array $customBrands = [],
        private readonly array $customManufacturers = [],
    ) {
        parent::__construct($generator);
    }

    /**
     * Non-proprietary generic medicine name (INN), e.g. "Amoxicillin".
     */
    public function genericName(): string
    {
        $medicine = static::randomElement(MedicineDataset::MEDICINES);

        return $medicine['generic'];
    }

    /**
     * Fictional, trademark-safe brand name, e.g. "Amoxigen" or "Paracure".
     * Uses custom brands if supplied to the provider constructor.
     */
    public function medicineBrandName(?string $stem = null): string
    {
        if ($this->customBrands !== []) {
            return static::randomElement($this->customBrands);
        }

        if ($stem === null) {
            $stems = array_merge(
                MedicineDataset::BRAND_PREFIXES,
                array_column(MedicineDataset::MEDICINES, 'brand_stem')
            );
            $stem = static::randomElement($stems);
        }

        $suffix = static::randomElement(MedicineDataset::BRAND_SUFFIXES);

        return $stem . $suffix;
    }

    /**
     * Dosage form, e.g. "Capsule", "Film-Coated Tablet", "Oral Suspension".
     */
    public function dosageForm(): string
    {
        if (self::$dosageFormsCache === null) {
            self::$dosageFormsCache = self::extractPresentationValues('form');
        }

        return static::randomElement(self::$dosageFormsCache);
    }

    /**
     * Dosage strength, e.g. "500mg", "250mg/5mL", "1%".
     */
    public function medicineStrength(): string
    {
        if (self::$strengthsCache === null) {
            self::$strengthsCache = self::extractPresentationValues('strength');
        }

        return static::randomElement(self::$strengthsCache);
    }

    /**
     * Route of administration, e.g. "Oral", "Topical", "Intravenous".
     */
    public function routeOfAdministration(): string
    {
        if (self::$routesCache === null) {
            self::$routesCache = self::extractPresentationValues('route');
        }

        return static::randomElement(self::$routesCache);
    }

    /**
     * Pharmacy packaging unit, e.g. "Box of 100 Tablets", "Bottle of 60mL".
     */
    public function medicinePackaging(): string
    {
        if (self::$packagingCache === null) {
            self::$packagingCache = self::extractPresentationValues('packaging');
        }

        return static::randomElement(self::$packagingCache);
    }

    /**
     * Therapeutic drug category, e.g. "Antibiotic", "Antihypertensive".
     */
    public function drugCategory(): string
    {
        if (self::$categoriesCache === null) {
            self::$categoriesCache = array_values(array_unique(
                array_column(MedicineDataset::MEDICINES, 'category')
            ));
        }

        return static::randomElement(self::$categoriesCache);
    }

    /**
     * WHO Anatomical Therapeutic Chemical (ATC) code, e.g. "J01CA04".
     */
    public function atcCode(): string
    {
        if (self::$atcCodesCache === null) {
            self::$atcCodesCache = array_values(array_unique(
                array_column(MedicineDataset::MEDICINES, 'atc')
            ));
        }

        return static::randomElement(self::$atcCodesCache);
    }

    /**
     * Dispensing classification: "OTC" or "Rx".
     */
    public function prescriptionType(): string
    {
        return static::randomElement(MedicineDataset::PRESCRIPTION_TYPES);
    }

    /**
     * Storage condition instruction, e.g. "Store below 25°C", "Refrigerate at 2°C–8°C".
     */
    public function storageCondition(): string
    {
        return static::randomElement(MedicineDataset::STORAGE_CONDITIONS);
    }

    /**
     * Fictional pharmaceutical manufacturer, e.g. "MedCore Laboratories".
     */
    public function medicineManufacturer(): string
    {
        $pool = $this->customManufacturers !== []
            ? $this->customManufacturers
            : MedicineDataset::MANUFACTURERS;

        return static::randomElement($pool);
    }

    /**
     * Pharmacy batch / lot number, e.g. "LOT-2026-4821".
     */
    public function medicineBatchNumber(string $prefix = 'LOT'): string
    {
        $cleanPrefix = strtoupper(trim($prefix));

        if ($cleanPrefix === '') {
            $cleanPrefix = 'LOT';
        }

        return sprintf('%s-%s-%s', $cleanPrefix, date('Y'), static::numerify('####'));
    }

    /**
     * Inventory SKU code, e.g. "MED-ABX-5042".
     */
    public function medicineSku(): string
    {
        return strtoupper(static::lexify('MED-???-')) . static::numerify('####');
    }

    /**
     * Valid synthetic EAN-13 barcode using GS1 restricted/internal prefix (200–299),
     * preventing collision with commercial retail product barcodes.
     */
    public function medicineBarcode(): string
    {
        $payload = '2' . static::numerify('###########'); // 12 digits starting with 2

        $sum = 0;
        for ($i = 0; $i < 12; $i++) {
            $digit = (int) $payload[$i];
            $sum += ($i % 2 === 0) ? $digit : ($digit * 3);
        }

        $checkDigit = (10 - ($sum % 10)) % 10;

        return $payload . $checkDigit;
    }

    /**
     * Realistic unit price rounded to 2 decimal places.
     */
    public function medicinePrice(float $min = 1.0, float $max = 250.0): float
    {
        if ($min < 0 || $max < $min) {
            throw new InvalidArgumentException(
                sprintf('Invalid price range: min (%s) must be >= 0 and <= max (%s).', $min, $max)
            );
        }

        return $this->generator->randomFloat(2, $min, $max);
    }

    /**
     * Expiry date tailored for pharmacy inventory states.
     *
     * @param 'valid'|'near_expiry'|'expired' $status
     */
    public function medicineExpiryDate(string $status = 'valid'): DateTime
    {
        return match ($status) {
            'valid' => $this->generator->dateTimeBetween('+3 months', '+3 years'),
            'near_expiry' => $this->generator->dateTimeBetween('+1 day', '+90 days'),
            'expired' => $this->generator->dateTimeBetween('-1 year', '-1 day'),
            default => throw new InvalidArgumentException(
                sprintf('Invalid expiry status "%s". Expected one of: valid, near_expiry, expired.', $status)
            ),
        };
    }

    /**
     * Coherent formatted display name, e.g. "Amoxicillin 500mg Capsule".
     */
    public function medicineName(bool $includeStrength = true): string
    {
        $item = static::randomElement(MedicineDataset::MEDICINES);
        $presentation = static::randomElement($item['presentations']);

        if ($includeStrength) {
            return sprintf('%s %s %s', $item['generic'], $presentation['strength'], $presentation['form']);
        }

        return sprintf('%s %s', $item['generic'], $presentation['form']);
    }

    /**
     * Complete, clinically coherent medicine record where generic name, dosage form,
     * strength, route, packaging, category, ATC code, and prescription type all match.
     *
     * Passing "prescription_type" ("OTC"|"Rx") or "category" in $overrides will
     * filter the underlying dataset pool when matching entries exist.
     *
     * @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    public function medicine(array $overrides = []): array
    {
        $pool = MedicineDataset::MEDICINES;

        if (isset($overrides['prescription_type']) && is_string($overrides['prescription_type'])) {
            $filtered = array_values(array_filter(
                $pool,
                static fn (array $m): bool => $m['type'] === $overrides['prescription_type']
            ));
            if ($filtered !== []) {
                $pool = $filtered;
            }
        }

        if (isset($overrides['category']) && is_string($overrides['category'])) {
            $filtered = array_values(array_filter(
                $pool,
                static fn (array $m): bool => $m['category'] === $overrides['category']
            ));
            if ($filtered !== []) {
                $pool = $filtered;
            }
        }

        $item = static::randomElement($pool);
        $presentation = static::randomElement($item['presentations']);

        $record = [
            'generic_name' => $item['generic'],
            'brand_name' => $this->medicineBrandName($item['brand_stem']),
            'display_name' => sprintf('%s %s %s', $item['generic'], $presentation['strength'], $presentation['form']),
            'dosage_form' => $presentation['form'],
            'strength' => $presentation['strength'],
            'route' => $presentation['route'],
            'packaging' => $presentation['packaging'],
            'category' => $item['category'],
            'atc_code' => $item['atc'],
            'prescription_type' => $item['type'],
            'storage_condition' => $item['storage'],
            'manufacturer' => $this->medicineManufacturer(),
            'batch_number' => $this->medicineBatchNumber(),
            'sku' => $this->medicineSku(),
            'barcode' => $this->medicineBarcode(),
            'unit_price' => $this->medicinePrice(),
            'expiry_date' => $this->medicineExpiryDate(),
        ];

        return array_merge($record, $overrides);
    }

    /**
     * @param 'form'|'strength'|'route'|'packaging' $field
     * @return list<string>
     */
    private static function extractPresentationValues(string $field): array
    {
        $values = [];

        foreach (MedicineDataset::MEDICINES as $medicine) {
            foreach ($medicine['presentations'] as $presentation) {
                $values[] = $presentation[$field];
            }
        }

        return array_values(array_unique($values));
    }
}
