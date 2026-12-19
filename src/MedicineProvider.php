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
    private static ?array $brandStemsCache = null;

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
        $medicine = static::randomElement(MedicineDataset::medicines());

        return $medicine['generic'];
    }

    /**
     * Fictional, trademark-safe brand name, e.g. "Amoxigen" or "Paracure".
     * Uses custom brands if supplied to the provider constructor (when no explicit stem is passed).
     */
    public function medicineBrandName(?string $stem = null): string
    {
        $cleanStem = $stem !== null ? trim($stem) : null;

        if ($cleanStem === '') {
            $cleanStem = null;
        }

        if ($cleanStem === null && $this->customBrands !== []) {
            return static::randomElement($this->customBrands);
        }

        if ($cleanStem === null) {
            if (self::$brandStemsCache === null) {
                self::$brandStemsCache = array_values(array_unique(array_merge(
                    MedicineDataset::BRAND_PREFIXES,
                    array_column(MedicineDataset::medicines(), 'brand_stem')
                )));
            }

            $cleanStem = static::randomElement(self::$brandStemsCache);
        }

        $suffix = static::randomElement(MedicineDataset::BRAND_SUFFIXES);

        return $cleanStem . $suffix;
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
                array_column(MedicineDataset::medicines(), 'category')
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
                array_column(MedicineDataset::medicines(), 'atc')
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
    public function medicineBatchNumber(string $prefix = 'LOT', ?int $year = null): string
    {
        $cleanPrefix = strtoupper((string) preg_replace('/[^A-Za-z0-9]/', '', $prefix));

        if ($cleanPrefix === '') {
            $cleanPrefix = 'LOT';
        }

        if ($year !== null && ($year < 1900 || $year > 2100)) {
            throw new InvalidArgumentException(
                sprintf('Invalid batch year "%d". Expected a four-digit year between 1900 and 2100.', $year)
            );
        }

        $batchYear = $year ?? (int) date('Y');

        return sprintf('%s-%04d-%s', $cleanPrefix, $batchYear, static::numerify('####'));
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
        if (!is_finite($min) || !is_finite($max) || $min < 0 || $max < $min) {
            throw new InvalidArgumentException(
                sprintf('Invalid price range: min (%s) must be finite, >= 0, and <= max (%s).', $min, $max)
            );
        }

        return $this->generator->randomFloat(2, $min, $max);
    }

    /**
     * Expiry date tailored for pharmacy inventory states.
     * Accepted statuses: "valid", "near_expiry", or "expired".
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
        $item = static::randomElement(MedicineDataset::medicines());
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
     * Passing "prescription_type" ("OTC"|"Rx") or "category" in $overrides filters
     * the underlying dataset pool case-insensitively when matching entries exist.
     *
     * @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    public function medicine(array $overrides = []): array
    {
        $pool = MedicineDataset::medicines();
        $matchedType = false;
        $matchedCategory = false;

        if (isset($overrides['prescription_type']) && is_string($overrides['prescription_type'])) {
            $wantedType = trim($overrides['prescription_type']);
            $filtered = array_values(array_filter(
                $pool,
                static fn (array $m): bool => strcasecmp($m['type'], $wantedType) === 0
            ));
            if ($filtered !== []) {
                $pool = $filtered;
                $matchedType = true;
            }
        }

        if (isset($overrides['category']) && is_string($overrides['category'])) {
            $wantedCategory = trim($overrides['category']);
            $filtered = array_values(array_filter(
                $pool,
                static fn (array $m): bool => strcasecmp($m['category'], $wantedCategory) === 0
            ));
            if ($filtered !== []) {
                $pool = $filtered;
                $matchedCategory = true;
            }
        }

        $item = static::randomElement($pool);
        $presentation = static::randomElement($item['presentations']);

        $brandName = $this->customBrands !== []
            ? $this->medicineBrandName()
            : $this->medicineBrandName($item['brand_stem']);

        $record = [
            'generic_name' => $item['generic'],
            'brand_name' => $brandName,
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

        $effectiveOverrides = $overrides;
        if ($matchedType) {
            unset($effectiveOverrides['prescription_type']);
        }
        if ($matchedCategory) {
            unset($effectiveOverrides['category']);
        }

        $merged = array_merge($record, $effectiveOverrides);

        if (
            !array_key_exists('display_name', $overrides)
            && (
                array_key_exists('generic_name', $overrides)
                || array_key_exists('strength', $overrides)
                || array_key_exists('dosage_form', $overrides)
            )
            && is_string($merged['generic_name'])
            && is_string($merged['strength'])
            && is_string($merged['dosage_form'])
        ) {
            $merged['display_name'] = sprintf(
                '%s %s %s',
                $merged['generic_name'],
                $merged['strength'],
                $merged['dosage_form']
            );
        }

        return $merged;
    }

    /**
     * @param 'form'|'strength'|'route'|'packaging' $field
     * @return list<string>
     */
    private static function extractPresentationValues(string $field): array
    {
        $values = [];

        foreach (MedicineDataset::medicines() as $medicine) {
            foreach ($medicine['presentations'] as $presentation) {
                $values[] = $presentation[$field];
            }
        }

        return array_values(array_unique($values));
    }
}
