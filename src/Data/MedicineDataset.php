<?php

declare(strict_types=1);

namespace Jamexuu\FakerMedicine\Data;

/**
 * Curated dataset of non-proprietary INN generic medicines, coherent dosage presentations,
 * and fictional brand/manufacturer pools for development, testing, and database seeding.
 *
 * Notice: Generic names and WHO ATC codes are non-proprietary public references.
 * All brand name stems/suffixes and manufacturer names are entirely fictional.
 *
 * @phpstan-type Presentation array{
 *     form: string,
 *     strength: string,
 *     route: string,
 *     packaging: string
 * }
 * @phpstan-type MedicineEntry array{
 *     generic: string,
 *     brand_stem: string,
 *     atc: string,
 *     category: string,
 *     type: 'OTC'|'Rx',
 *     storage: string,
 *     presentations: non-empty-list<Presentation>
 * }
 */
final class MedicineDataset
{
    /**
     * Curated INN medicines with clinically coherent presentations.
     *
     * @var array<int, array{
     *     generic: string,
     *     brand_stem: string,
     *     atc: string,
     *     category: string,
     *     type: 'OTC'|'Rx',
     *     storage: string,
     *     presentations: array<int, array{
     *         form: string,
     *         strength: string,
     *         route: string,
     *         packaging: string
     *     }>
     * }>
     */
    public const MEDICINES = [
        // Analgesics, Antipyretics & NSAIDs
        [
            'generic' => 'Paracetamol',
            'brand_stem' => 'Para',
            'atc' => 'N02BE01',
            'category' => 'Analgesic / Antipyretic',
            'type' => 'OTC',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '500mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
                ['form' => 'Tablet', 'strength' => '500mg', 'route' => 'Oral', 'packaging' => 'Blister Pack of 10 Tablets'],
                ['form' => 'Oral Suspension', 'strength' => '250mg/5mL', 'route' => 'Oral', 'packaging' => 'Bottle of 60mL'],
                ['form' => 'Oral Drops', 'strength' => '100mg/mL', 'route' => 'Oral', 'packaging' => 'Dropper Bottle of 15mL'],
            ],
        ],
        [
            'generic' => 'Ibuprofen',
            'brand_stem' => 'Ibu',
            'atc' => 'M01AE01',
            'category' => 'NSAID',
            'type' => 'OTC',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '200mg', 'route' => 'Oral', 'packaging' => 'Blister Pack of 10 Tablets'],
                ['form' => 'Film-Coated Tablet', 'strength' => '400mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
                ['form' => 'Softgel Capsule', 'strength' => '400mg', 'route' => 'Oral', 'packaging' => 'Blister Pack of 10 Capsules'],
                ['form' => 'Oral Suspension', 'strength' => '100mg/5mL', 'route' => 'Oral', 'packaging' => 'Bottle of 60mL'],
            ],
        ],
        [
            'generic' => 'Naproxen',
            'brand_stem' => 'Napro',
            'atc' => 'M01AE02',
            'category' => 'NSAID',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '250mg', 'route' => 'Oral', 'packaging' => 'Box of 50 Tablets'],
                ['form' => 'Film-Coated Tablet', 'strength' => '500mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
            ],
        ],
        [
            'generic' => 'Mefenamic Acid',
            'brand_stem' => 'Mefen',
            'atc' => 'M01AG01',
            'category' => 'NSAID',
            'type' => 'Rx',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Capsule', 'strength' => '250mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Capsules'],
                ['form' => 'Film-Coated Tablet', 'strength' => '500mg', 'route' => 'Oral', 'packaging' => 'Blister Pack of 10 Tablets'],
            ],
        ],
        [
            'generic' => 'Celecoxib',
            'brand_stem' => 'Celeco',
            'atc' => 'M01AH01',
            'category' => 'NSAID',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Capsule', 'strength' => '200mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Capsules'],
                ['form' => 'Capsule', 'strength' => '400mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Capsules'],
            ],
        ],
        [
            'generic' => 'Acetylsalicylic Acid',
            'brand_stem' => 'Aspi',
            'atc' => 'N02BA01',
            'category' => 'Analgesic / Antiplatelet',
            'type' => 'OTC',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Enteric-Coated Tablet', 'strength' => '80mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
                ['form' => 'Tablet', 'strength' => '325mg', 'route' => 'Oral', 'packaging' => 'Bottle of 100 Tablets'],
            ],
        ],
        [
            'generic' => 'Diclofenac',
            'brand_stem' => 'Diclo',
            'atc' => 'M01AB05',
            'category' => 'NSAID',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Enteric-Coated Tablet', 'strength' => '50mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
                ['form' => 'Gel', 'strength' => '1%', 'route' => 'Topical', 'packaging' => 'Tube of 30g'],
                ['form' => 'Solution for Injection', 'strength' => '75mg/3mL', 'route' => 'Intramuscular', 'packaging' => 'Box of 5 Ampoules'],
            ],
        ],
        [
            'generic' => 'Tramadol',
            'brand_stem' => 'Trama',
            'atc' => 'N02AX02',
            'category' => 'Analgesic',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Capsule', 'strength' => '50mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Capsules'],
                ['form' => 'Solution for Injection', 'strength' => '50mg/mL', 'route' => 'Intravenous', 'packaging' => 'Box of 5 Ampoules'],
            ],
        ],

        // Antibiotics
        [
            'generic' => 'Amoxicillin',
            'brand_stem' => 'Amoxi',
            'atc' => 'J01CA04',
            'category' => 'Antibiotic',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Capsule', 'strength' => '250mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Capsules'],
                ['form' => 'Capsule', 'strength' => '500mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Capsules'],
                ['form' => 'Oral Suspension', 'strength' => '250mg/5mL', 'route' => 'Oral', 'packaging' => 'Bottle of 60mL'],
            ],
        ],
        [
            'generic' => 'Amoxicillin + Clavulanic Acid',
            'brand_stem' => 'Clavox',
            'atc' => 'J01CR02',
            'category' => 'Antibiotic',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Film-Coated Tablet', 'strength' => '625mg', 'route' => 'Oral', 'packaging' => 'Box of 14 Tablets'],
                ['form' => 'Film-Coated Tablet', 'strength' => '1000mg', 'route' => 'Oral', 'packaging' => 'Box of 14 Tablets'],
                ['form' => 'Oral Suspension', 'strength' => '457mg/5mL', 'route' => 'Oral', 'packaging' => 'Bottle of 70mL'],
            ],
        ],
        [
            'generic' => 'Azithromycin',
            'brand_stem' => 'Azith',
            'atc' => 'J01FA10',
            'category' => 'Antibiotic',
            'type' => 'Rx',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Film-Coated Tablet', 'strength' => '500mg', 'route' => 'Oral', 'packaging' => 'Blister Pack of 3 Tablets'],
                ['form' => 'Oral Suspension', 'strength' => '200mg/5mL', 'route' => 'Oral', 'packaging' => 'Bottle of 15mL'],
            ],
        ],
        [
            'generic' => 'Cefalexin',
            'brand_stem' => 'Cefal',
            'atc' => 'J01DB01',
            'category' => 'Antibiotic',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Capsule', 'strength' => '500mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Capsules'],
                ['form' => 'Oral Suspension', 'strength' => '250mg/5mL', 'route' => 'Oral', 'packaging' => 'Bottle of 60mL'],
            ],
        ],
        [
            'generic' => 'Cefuroxime',
            'brand_stem' => 'Cefur',
            'atc' => 'J01DC02',
            'category' => 'Antibiotic',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Film-Coated Tablet', 'strength' => '500mg', 'route' => 'Oral', 'packaging' => 'Box of 10 Tablets'],
                ['form' => 'Powder for Injection', 'strength' => '750mg', 'route' => 'Intravenous', 'packaging' => 'Vial 750mg'],
            ],
        ],
        [
            'generic' => 'Ceftriaxone',
            'brand_stem' => 'Ceftri',
            'atc' => 'J01DD04',
            'category' => 'Antibiotic',
            'type' => 'Rx',
            'storage' => 'Protect from light and moisture',
            'presentations' => [
                ['form' => 'Powder for Injection', 'strength' => '1g', 'route' => 'Intravenous', 'packaging' => 'Vial 1g'],
                ['form' => 'Powder for Injection', 'strength' => '500mg', 'route' => 'Intramuscular', 'packaging' => 'Vial 500mg'],
            ],
        ],
        [
            'generic' => 'Ciprofloxacin',
            'brand_stem' => 'Cipro',
            'atc' => 'J01MA02',
            'category' => 'Antibiotic',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Film-Coated Tablet', 'strength' => '500mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
                ['form' => 'Eye Drops', 'strength' => '0.3%', 'route' => 'Ophthalmic', 'packaging' => 'Dropper Bottle of 5mL'],
            ],
        ],
        [
            'generic' => 'Doxycycline',
            'brand_stem' => 'Doxy',
            'atc' => 'J01AA02',
            'category' => 'Antibiotic',
            'type' => 'Rx',
            'storage' => 'Protect from light and moisture',
            'presentations' => [
                ['form' => 'Capsule', 'strength' => '100mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Capsules'],
                ['form' => 'Tablet', 'strength' => '100mg', 'route' => 'Oral', 'packaging' => 'Blister Pack of 10 Tablets'],
            ],
        ],
        [
            'generic' => 'Metronidazole',
            'brand_stem' => 'Metro',
            'atc' => 'J01XD01',
            'category' => 'Antibiotic / Antiprotozoal',
            'type' => 'Rx',
            'storage' => 'Protect from light and moisture',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '500mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
                ['form' => 'Oral Suspension', 'strength' => '125mg/5mL', 'route' => 'Oral', 'packaging' => 'Bottle of 60mL'],
                ['form' => 'Solution for Infusion', 'strength' => '500mg/100mL', 'route' => 'Intravenous', 'packaging' => 'IV Bottle of 100mL'],
            ],
        ],
        [
            'generic' => 'Clindamycin',
            'brand_stem' => 'Clinda',
            'atc' => 'J01FF01',
            'category' => 'Antibiotic',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Capsule', 'strength' => '300mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Capsules'],
                ['form' => 'Topical Solution', 'strength' => '1%', 'route' => 'Topical', 'packaging' => 'Bottle of 30mL'],
            ],
        ],
        [
            'generic' => 'Clarithromycin',
            'brand_stem' => 'Clari',
            'atc' => 'J01FA09',
            'category' => 'Antibiotic',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Film-Coated Tablet', 'strength' => '500mg', 'route' => 'Oral', 'packaging' => 'Box of 14 Tablets'],
                ['form' => 'Oral Suspension', 'strength' => '250mg/5mL', 'route' => 'Oral', 'packaging' => 'Bottle of 50mL'],
            ],
        ],
        [
            'generic' => 'Sulfamethoxazole + Trimethoprim',
            'brand_stem' => 'Cotrim',
            'atc' => 'J01EE01',
            'category' => 'Antibiotic',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '800mg/160mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
                ['form' => 'Oral Suspension', 'strength' => '200mg/40mg per 5mL', 'route' => 'Oral', 'packaging' => 'Bottle of 60mL'],
            ],
        ],

        // Antifungals & Antivirals
        [
            'generic' => 'Fluconazole',
            'brand_stem' => 'Fluco',
            'atc' => 'J02AC01',
            'category' => 'Antifungal',
            'type' => 'Rx',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Capsule', 'strength' => '150mg', 'route' => 'Oral', 'packaging' => 'Blister Pack of 1 Capsule'],
                ['form' => 'Capsule', 'strength' => '200mg', 'route' => 'Oral', 'packaging' => 'Box of 10 Capsules'],
            ],
        ],
        [
            'generic' => 'Clotrimazole',
            'brand_stem' => 'Clotri',
            'atc' => 'D01AC01',
            'category' => 'Antifungal',
            'type' => 'OTC',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Cream', 'strength' => '1%', 'route' => 'Topical', 'packaging' => 'Tube of 20g'],
                ['form' => 'Topical Solution', 'strength' => '1%', 'route' => 'Topical', 'packaging' => 'Dropper Bottle of 20mL'],
            ],
        ],
        [
            'generic' => 'Ketoconazole',
            'brand_stem' => 'Keto',
            'atc' => 'D01AC08',
            'category' => 'Antifungal',
            'type' => 'OTC',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Cream', 'strength' => '2%', 'route' => 'Topical', 'packaging' => 'Tube of 15g'],
                ['form' => 'Medicated Shampoo', 'strength' => '2%', 'route' => 'Topical', 'packaging' => 'Bottle of 100mL'],
            ],
        ],
        [
            'generic' => 'Aciclovir',
            'brand_stem' => 'Aciclo',
            'atc' => 'J05AB01',
            'category' => 'Antiviral',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '400mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Tablets'],
                ['form' => 'Tablet', 'strength' => '800mg', 'route' => 'Oral', 'packaging' => 'Box of 35 Tablets'],
                ['form' => 'Cream', 'strength' => '5%', 'route' => 'Topical', 'packaging' => 'Tube of 5g'],
            ],
        ],
        [
            'generic' => 'Oseltamivir',
            'brand_stem' => 'Oselta',
            'atc' => 'J05AH02',
            'category' => 'Antiviral',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Capsule', 'strength' => '75mg', 'route' => 'Oral', 'packaging' => 'Blister Pack of 10 Capsules'],
            ],
        ],

        // Antihistamines & Allergy
        [
            'generic' => 'Cetirizine',
            'brand_stem' => 'Cetir',
            'atc' => 'R06AE07',
            'category' => 'Antihistamine',
            'type' => 'OTC',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Film-Coated Tablet', 'strength' => '10mg', 'route' => 'Oral', 'packaging' => 'Blister Pack of 10 Tablets'],
                ['form' => 'Syrup', 'strength' => '5mg/5mL', 'route' => 'Oral', 'packaging' => 'Bottle of 60mL'],
            ],
        ],
        [
            'generic' => 'Loratadine',
            'brand_stem' => 'Lorat',
            'atc' => 'R06AX13',
            'category' => 'Antihistamine',
            'type' => 'OTC',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '10mg', 'route' => 'Oral', 'packaging' => 'Blister Pack of 10 Tablets'],
                ['form' => 'Syrup', 'strength' => '5mg/5mL', 'route' => 'Oral', 'packaging' => 'Bottle of 60mL'],
            ],
        ],
        [
            'generic' => 'Diphenhydramine',
            'brand_stem' => 'Diphen',
            'atc' => 'R06AA02',
            'category' => 'Antihistamine',
            'type' => 'OTC',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Capsule', 'strength' => '25mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Capsules'],
                ['form' => 'Capsule', 'strength' => '50mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Capsules'],
                ['form' => 'Syrup', 'strength' => '12.5mg/5mL', 'route' => 'Oral', 'packaging' => 'Bottle of 60mL'],
            ],
        ],
        [
            'generic' => 'Fexofenadine',
            'brand_stem' => 'Fexo',
            'atc' => 'R06AX26',
            'category' => 'Antihistamine',
            'type' => 'OTC',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Film-Coated Tablet', 'strength' => '120mg', 'route' => 'Oral', 'packaging' => 'Box of 10 Tablets'],
                ['form' => 'Film-Coated Tablet', 'strength' => '180mg', 'route' => 'Oral', 'packaging' => 'Box of 10 Tablets'],
            ],
        ],
        [
            'generic' => 'Chlorphenamine',
            'brand_stem' => 'Chlorphen',
            'atc' => 'R06AB04',
            'category' => 'Antihistamine',
            'type' => 'OTC',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '4mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
                ['form' => 'Syrup', 'strength' => '2mg/5mL', 'route' => 'Oral', 'packaging' => 'Bottle of 60mL'],
            ],
        ],

        // Respiratory & Cough/Cold
        [
            'generic' => 'Salbutamol',
            'brand_stem' => 'Salbu',
            'atc' => 'R03AC02',
            'category' => 'Bronchodilator',
            'type' => 'Rx',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Inhaler', 'strength' => '100mcg/actuation', 'route' => 'Inhalation', 'packaging' => 'Metered-Dose Inhaler (200 doses)'],
                ['form' => 'Nebulizer Solution', 'strength' => '2.5mg/2.5mL', 'route' => 'Inhalation', 'packaging' => 'Box of 30 Nebules'],
                ['form' => 'Syrup', 'strength' => '2mg/5mL', 'route' => 'Oral', 'packaging' => 'Bottle of 60mL'],
            ],
        ],
        [
            'generic' => 'Budesonide',
            'brand_stem' => 'Budes',
            'atc' => 'R03BA02',
            'category' => 'Corticosteroid / Respiratory',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Inhaler', 'strength' => '200mcg/actuation', 'route' => 'Inhalation', 'packaging' => 'Dry Powder Inhaler (120 doses)'],
                ['form' => 'Nasal Spray', 'strength' => '64mcg/spray', 'route' => 'Nasal', 'packaging' => 'Spray Bottle (120 sprays)'],
            ],
        ],
        [
            'generic' => 'Montelukast',
            'brand_stem' => 'Monte',
            'atc' => 'R03DC03',
            'category' => 'Antiasthmatic',
            'type' => 'Rx',
            'storage' => 'Protect from light and moisture',
            'presentations' => [
                ['form' => 'Film-Coated Tablet', 'strength' => '10mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Tablets'],
                ['form' => 'Chewable Tablet', 'strength' => '5mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Tablets'],
            ],
        ],
        [
            'generic' => 'Dextromethorphan',
            'brand_stem' => 'Dextro',
            'atc' => 'R05DA09',
            'category' => 'Antitussive',
            'type' => 'OTC',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Syrup', 'strength' => '15mg/5mL', 'route' => 'Oral', 'packaging' => 'Bottle of 60mL'],
                ['form' => 'Lozenge', 'strength' => '10mg', 'route' => 'Oral', 'packaging' => 'Pack of 12 Lozenges'],
            ],
        ],
        [
            'generic' => 'Guaifenesin',
            'brand_stem' => 'Guaif',
            'atc' => 'R05CA03',
            'category' => 'Expectorant',
            'type' => 'OTC',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Syrup', 'strength' => '100mg/5mL', 'route' => 'Oral', 'packaging' => 'Bottle of 120mL'],
                ['form' => 'Extended-Release Tablet', 'strength' => '600mg', 'route' => 'Oral', 'packaging' => 'Box of 20 Tablets'],
            ],
        ],
        [
            'generic' => 'Carbocisteine',
            'brand_stem' => 'Carbo',
            'atc' => 'R05CB03',
            'category' => 'Mucolytic',
            'type' => 'OTC',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Capsule', 'strength' => '500mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Capsules'],
                ['form' => 'Syrup', 'strength' => '250mg/5mL', 'route' => 'Oral', 'packaging' => 'Bottle of 60mL'],
            ],
        ],
        [
            'generic' => 'Ambroxol',
            'brand_stem' => 'Ambro',
            'atc' => 'R05CB06',
            'category' => 'Mucolytic',
            'type' => 'OTC',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '30mg', 'route' => 'Oral', 'packaging' => 'Blister Pack of 10 Tablets'],
                ['form' => 'Syrup', 'strength' => '30mg/5mL', 'route' => 'Oral', 'packaging' => 'Bottle of 60mL'],
            ],
        ],
        [
            'generic' => 'Oxymetazoline',
            'brand_stem' => 'Oxymet',
            'atc' => 'R01AA05',
            'category' => 'Nasal Decongestant',
            'type' => 'OTC',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Nasal Spray', 'strength' => '0.05%', 'route' => 'Nasal', 'packaging' => 'Spray Bottle of 15mL'],
            ],
        ],

        // Cardiovascular
        [
            'generic' => 'Amlodipine',
            'brand_stem' => 'Amlo',
            'atc' => 'C08CA01',
            'category' => 'Antihypertensive',
            'type' => 'Rx',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '5mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
                ['form' => 'Tablet', 'strength' => '10mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
            ],
        ],
        [
            'generic' => 'Losartan',
            'brand_stem' => 'Losar',
            'atc' => 'C09CA01',
            'category' => 'Antihypertensive',
            'type' => 'Rx',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Film-Coated Tablet', 'strength' => '50mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
                ['form' => 'Film-Coated Tablet', 'strength' => '100mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Tablets'],
            ],
        ],
        [
            'generic' => 'Telmisartan',
            'brand_stem' => 'Telmi',
            'atc' => 'C09CA07',
            'category' => 'Antihypertensive',
            'type' => 'Rx',
            'storage' => 'Protect from light and moisture',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '40mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Tablets'],
                ['form' => 'Tablet', 'strength' => '80mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Tablets'],
            ],
        ],
        [
            'generic' => 'Enalapril',
            'brand_stem' => 'Enala',
            'atc' => 'C09AA02',
            'category' => 'Antihypertensive',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '5mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
                ['form' => 'Tablet', 'strength' => '10mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
            ],
        ],
        [
            'generic' => 'Lisinopril',
            'brand_stem' => 'Lisino',
            'atc' => 'C09AA03',
            'category' => 'Antihypertensive',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '10mg', 'route' => 'Oral', 'packaging' => 'Bottle of 30 Tablets'],
                ['form' => 'Tablet', 'strength' => '20mg', 'route' => 'Oral', 'packaging' => 'Bottle of 30 Tablets'],
            ],
        ],
        [
            'generic' => 'Metoprolol',
            'brand_stem' => 'Metopro',
            'atc' => 'C07AB02',
            'category' => 'Beta Blocker',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '50mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
                ['form' => 'Extended-Release Tablet', 'strength' => '100mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Tablets'],
            ],
        ],
        [
            'generic' => 'Bisoprolol',
            'brand_stem' => 'Bisopro',
            'atc' => 'C07AB07',
            'category' => 'Beta Blocker',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Film-Coated Tablet', 'strength' => '2.5mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Tablets'],
                ['form' => 'Film-Coated Tablet', 'strength' => '5mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Tablets'],
            ],
        ],
        [
            'generic' => 'Hydrochlorothiazide',
            'brand_stem' => 'Thiazi',
            'atc' => 'C03AA03',
            'category' => 'Diuretic',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '12.5mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
                ['form' => 'Tablet', 'strength' => '25mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
            ],
        ],
        [
            'generic' => 'Furosemide',
            'brand_stem' => 'Furo',
            'atc' => 'C03CA01',
            'category' => 'Diuretic',
            'type' => 'Rx',
            'storage' => 'Protect from light and moisture',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '40mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
                ['form' => 'Solution for Injection', 'strength' => '20mg/2mL', 'route' => 'Intravenous', 'packaging' => 'Box of 10 Ampoules'],
            ],
        ],
        [
            'generic' => 'Atorvastatin',
            'brand_stem' => 'Atorva',
            'atc' => 'C10AA05',
            'category' => 'Lipid-Lowering Agent',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Film-Coated Tablet', 'strength' => '20mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Tablets'],
                ['form' => 'Film-Coated Tablet', 'strength' => '40mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Tablets'],
            ],
        ],
        [
            'generic' => 'Simvastatin',
            'brand_stem' => 'Simva',
            'atc' => 'C10AA01',
            'category' => 'Lipid-Lowering Agent',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Film-Coated Tablet', 'strength' => '20mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
                ['form' => 'Film-Coated Tablet', 'strength' => '40mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Tablets'],
            ],
        ],
        [
            'generic' => 'Rosuvastatin',
            'brand_stem' => 'Rosuva',
            'atc' => 'C10AA07',
            'category' => 'Lipid-Lowering Agent',
            'type' => 'Rx',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Film-Coated Tablet', 'strength' => '10mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Tablets'],
                ['form' => 'Film-Coated Tablet', 'strength' => '20mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Tablets'],
            ],
        ],
        [
            'generic' => 'Clopidogrel',
            'brand_stem' => 'Clopi',
            'atc' => 'B01AC04',
            'category' => 'Antiplatelet',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Film-Coated Tablet', 'strength' => '75mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Tablets'],
            ],
        ],
        [
            'generic' => 'Warfarin',
            'brand_stem' => 'Warfa',
            'atc' => 'B01AA03',
            'category' => 'Anticoagulant',
            'type' => 'Rx',
            'storage' => 'Protect from light and moisture',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '2.5mg', 'route' => 'Oral', 'packaging' => 'Bottle of 100 Tablets'],
                ['form' => 'Tablet', 'strength' => '5mg', 'route' => 'Oral', 'packaging' => 'Bottle of 100 Tablets'],
            ],
        ],

        // Endocrine & Metabolic
        [
            'generic' => 'Metformin',
            'brand_stem' => 'Metfor',
            'atc' => 'A10BA02',
            'category' => 'Antidiabetic',
            'type' => 'Rx',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Film-Coated Tablet', 'strength' => '500mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
                ['form' => 'Extended-Release Tablet', 'strength' => '500mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Tablets'],
                ['form' => 'Film-Coated Tablet', 'strength' => '850mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
            ],
        ],
        [
            'generic' => 'Gliclazide',
            'brand_stem' => 'Glicla',
            'atc' => 'A10BB09',
            'category' => 'Antidiabetic',
            'type' => 'Rx',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Modified-Release Tablet', 'strength' => '30mg', 'route' => 'Oral', 'packaging' => 'Box of 60 Tablets'],
                ['form' => 'Modified-Release Tablet', 'strength' => '60mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Tablets'],
            ],
        ],
        [
            'generic' => 'Glimepiride',
            'brand_stem' => 'Glimep',
            'atc' => 'A10BB12',
            'category' => 'Antidiabetic',
            'type' => 'Rx',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '2mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Tablets'],
                ['form' => 'Tablet', 'strength' => '4mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Tablets'],
            ],
        ],
        [
            'generic' => 'Sitagliptin',
            'brand_stem' => 'Sitagli',
            'atc' => 'A10BH01',
            'category' => 'Antidiabetic',
            'type' => 'Rx',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Film-Coated Tablet', 'strength' => '50mg', 'route' => 'Oral', 'packaging' => 'Box of 28 Tablets'],
                ['form' => 'Film-Coated Tablet', 'strength' => '100mg', 'route' => 'Oral', 'packaging' => 'Box of 28 Tablets'],
            ],
        ],
        [
            'generic' => 'Insulin Glargine',
            'brand_stem' => 'Glargi',
            'atc' => 'A10AE04',
            'category' => 'Antidiabetic',
            'type' => 'Rx',
            'storage' => 'Refrigerate at 2°C–8°C',
            'presentations' => [
                ['form' => 'Solution for Injection', 'strength' => '100 IU/mL', 'route' => 'Subcutaneous', 'packaging' => 'Pre-filled Pen 3mL'],
            ],
        ],
        [
            'generic' => 'Levothyroxine',
            'brand_stem' => 'Levothy',
            'atc' => 'H03AA01',
            'category' => 'Thyroid Hormone',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '50mcg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
                ['form' => 'Tablet', 'strength' => '100mcg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
            ],
        ],

        // Gastrointestinal
        [
            'generic' => 'Omeprazole',
            'brand_stem' => 'Omep',
            'atc' => 'A02BC01',
            'category' => 'Proton Pump Inhibitor',
            'type' => 'OTC',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Delayed-Release Capsule', 'strength' => '20mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Capsules'],
                ['form' => 'Delayed-Release Capsule', 'strength' => '40mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Capsules'],
            ],
        ],
        [
            'generic' => 'Pantoprazole',
            'brand_stem' => 'Panto',
            'atc' => 'A02BC02',
            'category' => 'Proton Pump Inhibitor',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Enteric-Coated Tablet', 'strength' => '40mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Tablets'],
                ['form' => 'Powder for Injection', 'strength' => '40mg', 'route' => 'Intravenous', 'packaging' => 'Vial 40mg'],
            ],
        ],
        [
            'generic' => 'Famotidine',
            'brand_stem' => 'Famo',
            'atc' => 'A02BA03',
            'category' => 'H2 Receptor Antagonist',
            'type' => 'OTC',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Film-Coated Tablet', 'strength' => '20mg', 'route' => 'Oral', 'packaging' => 'Blister Pack of 10 Tablets'],
                ['form' => 'Film-Coated Tablet', 'strength' => '40mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Tablets'],
            ],
        ],
        [
            'generic' => 'Aluminum Hydroxide + Magnesium Hydroxide',
            'brand_stem' => 'Alumag',
            'atc' => 'A02AD01',
            'category' => 'Antacid',
            'type' => 'OTC',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Chewable Tablet', 'strength' => '200mg/200mg', 'route' => 'Oral', 'packaging' => 'Blister Pack of 10 Tablets'],
                ['form' => 'Oral Suspension', 'strength' => '225mg/200mg per 5mL', 'route' => 'Oral', 'packaging' => 'Bottle of 120mL'],
            ],
        ],
        [
            'generic' => 'Loperamide',
            'brand_stem' => 'Lopera',
            'atc' => 'A07DA03',
            'category' => 'Antidiarrheal',
            'type' => 'OTC',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Capsule', 'strength' => '2mg', 'route' => 'Oral', 'packaging' => 'Blister Pack of 10 Capsules'],
            ],
        ],
        [
            'generic' => 'Oral Rehydration Salts',
            'brand_stem' => 'Hydra',
            'atc' => 'A07CA',
            'category' => 'Electrolyte Replenisher',
            'type' => 'OTC',
            'storage' => 'Store in a cool, dry place',
            'presentations' => [
                ['form' => 'Oral Powder Sachet', 'strength' => '20.5g/L', 'route' => 'Oral', 'packaging' => 'Box of 10 Sachets'],
            ],
        ],
        [
            'generic' => 'Ondansetron',
            'brand_stem' => 'Ondan',
            'atc' => 'A04AA01',
            'category' => 'Antiemetic',
            'type' => 'Rx',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Film-Coated Tablet', 'strength' => '4mg', 'route' => 'Oral', 'packaging' => 'Box of 10 Tablets'],
                ['form' => 'Solution for Injection', 'strength' => '4mg/2mL', 'route' => 'Intravenous', 'packaging' => 'Box of 5 Ampoules'],
            ],
        ],
        [
            'generic' => 'Metoclopramide',
            'brand_stem' => 'Metoclo',
            'atc' => 'A03FA01',
            'category' => 'Antiemetic / Prokinetic',
            'type' => 'Rx',
            'storage' => 'Protect from light and moisture',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '10mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
                ['form' => 'Solution for Injection', 'strength' => '10mg/2mL', 'route' => 'Intravenous', 'packaging' => 'Box of 10 Ampoules'],
            ],
        ],
        [
            'generic' => 'Lactulose',
            'brand_stem' => 'Lactu',
            'atc' => 'A06AD11',
            'category' => 'Laxative',
            'type' => 'OTC',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Oral Solution', 'strength' => '3.3g/5mL', 'route' => 'Oral', 'packaging' => 'Bottle of 120mL'],
            ],
        ],

        // Corticosteroids & Dermatology
        [
            'generic' => 'Prednisone',
            'brand_stem' => 'Predni',
            'atc' => 'H02AB07',
            'category' => 'Corticosteroid',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '5mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
                ['form' => 'Tablet', 'strength' => '20mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
            ],
        ],
        [
            'generic' => 'Dexamethasone',
            'brand_stem' => 'Dexa',
            'atc' => 'H02AB02',
            'category' => 'Corticosteroid',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '4mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
                ['form' => 'Solution for Injection', 'strength' => '4mg/mL', 'route' => 'Intravenous', 'packaging' => 'Box of 10 Ampoules'],
            ],
        ],
        [
            'generic' => 'Hydrocortisone',
            'brand_stem' => 'Hydrocort',
            'atc' => 'D07AA02',
            'category' => 'Corticosteroid',
            'type' => 'OTC',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Cream', 'strength' => '1%', 'route' => 'Topical', 'packaging' => 'Tube of 15g'],
                ['form' => 'Ointment', 'strength' => '1%', 'route' => 'Topical', 'packaging' => 'Tube of 15g'],
            ],
        ],
        [
            'generic' => 'Mupirocin',
            'brand_stem' => 'Mupir',
            'atc' => 'D06AX09',
            'category' => 'Topical Antibiotic',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Ointment', 'strength' => '2%', 'route' => 'Topical', 'packaging' => 'Tube of 15g'],
            ],
        ],

        // Central Nervous System
        [
            'generic' => 'Sertraline',
            'brand_stem' => 'Sertra',
            'atc' => 'N06AB06',
            'category' => 'Antidepressant',
            'type' => 'Rx',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Film-Coated Tablet', 'strength' => '50mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Tablets'],
                ['form' => 'Film-Coated Tablet', 'strength' => '100mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Tablets'],
            ],
        ],
        [
            'generic' => 'Fluoxetine',
            'brand_stem' => 'Fluox',
            'atc' => 'N06AB03',
            'category' => 'Antidepressant',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Capsule', 'strength' => '20mg', 'route' => 'Oral', 'packaging' => 'Box of 30 Capsules'],
            ],
        ],
        [
            'generic' => 'Gabapentin',
            'brand_stem' => 'Gaba',
            'atc' => 'N02BF01',
            'category' => 'Anticonvulsant / Neuropathic Agent',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Capsule', 'strength' => '100mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Capsules'],
                ['form' => 'Capsule', 'strength' => '300mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Capsules'],
            ],
        ],

        // Vitamins, Minerals & Supplements
        [
            'generic' => 'Ascorbic Acid',
            'brand_stem' => 'Ascor',
            'atc' => 'A11GA01',
            'category' => 'Vitamin / Supplement',
            'type' => 'OTC',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '500mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
                ['form' => 'Chewable Tablet', 'strength' => '500mg', 'route' => 'Oral', 'packaging' => 'Bottle of 60 Tablets'],
                ['form' => 'Syrup', 'strength' => '100mg/5mL', 'route' => 'Oral', 'packaging' => 'Bottle of 120mL'],
            ],
        ],
        [
            'generic' => 'Colecalciferol',
            'brand_stem' => 'Colecal',
            'atc' => 'A11CC05',
            'category' => 'Vitamin / Supplement',
            'type' => 'OTC',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Softgel Capsule', 'strength' => '1000 IU', 'route' => 'Oral', 'packaging' => 'Bottle of 60 Capsules'],
                ['form' => 'Softgel Capsule', 'strength' => '2000 IU', 'route' => 'Oral', 'packaging' => 'Bottle of 60 Capsules'],
            ],
        ],
        [
            'generic' => 'Ferrous Sulfate',
            'brand_stem' => 'Ferro',
            'atc' => 'B03AA07',
            'category' => 'Hematinic / Mineral',
            'type' => 'OTC',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Film-Coated Tablet', 'strength' => '325mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
            ],
        ],
        [
            'generic' => 'Folic Acid',
            'brand_stem' => 'Foli',
            'atc' => 'B03BB01',
            'category' => 'Vitamin / Supplement',
            'type' => 'OTC',
            'storage' => 'Protect from light and moisture',
            'presentations' => [
                ['form' => 'Tablet', 'strength' => '5mg', 'route' => 'Oral', 'packaging' => 'Box of 100 Tablets'],
                ['form' => 'Tablet', 'strength' => '400mcg', 'route' => 'Oral', 'packaging' => 'Bottle of 100 Tablets'],
            ],
        ],
        [
            'generic' => 'Zinc Sulfate',
            'brand_stem' => 'Zinco',
            'atc' => 'A12CB01',
            'category' => 'Mineral Supplement',
            'type' => 'OTC',
            'storage' => 'Store below 30°C',
            'presentations' => [
                ['form' => 'Oral Solution', 'strength' => '20mg/5mL', 'route' => 'Oral', 'packaging' => 'Bottle of 60mL'],
                ['form' => 'Tablet', 'strength' => '20mg', 'route' => 'Oral', 'packaging' => 'Blister Pack of 10 Tablets'],
            ],
        ],

        // Ophthalmics & Otics
        [
            'generic' => 'Carboxymethylcellulose',
            'brand_stem' => 'Ocu',
            'atc' => 'S01XA20',
            'category' => 'Ophthalmic Lubricant',
            'type' => 'OTC',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Eye Drops', 'strength' => '0.5%', 'route' => 'Ophthalmic', 'packaging' => 'Dropper Bottle of 15mL'],
            ],
        ],
        [
            'generic' => 'Tobramycin',
            'brand_stem' => 'Tobra',
            'atc' => 'S01AA12',
            'category' => 'Ophthalmic Antibiotic',
            'type' => 'Rx',
            'storage' => 'Store below 25°C',
            'presentations' => [
                ['form' => 'Eye Drops', 'strength' => '0.3%', 'route' => 'Ophthalmic', 'packaging' => 'Dropper Bottle of 5mL'],
                ['form' => 'Ophthalmic Ointment', 'strength' => '0.3%', 'route' => 'Ophthalmic', 'packaging' => 'Tube of 3.5g'],
            ],
        ],
    ];

    /**
     * Fictional suffixes appended to generic stems to synthesize trademark-safe brand names.
     *
     * @var array<int, string>
     */
    public const BRAND_SUFFIXES = [
        'cure',
        'gen',
        'med',
        'care',
        'rel',
        'cal',
        'nova',
        'zen',
        'shield',
        'vita',
        'flux',
        'plex',
        'nex',
        'ease',
        'guard',
    ];

    /**
     * Fictional standalone prefixes for general brand name generation.
     *
     * @var array<int, string>
     */
    public const BRAND_PREFIXES = [
        'Velo',
        'Soli',
        'Cura',
        'Medi',
        'Bio',
        'Alti',
        'Nova',
        'Zeno',
        'Aure',
        'Thera',
        'Priva',
        'Omni',
        'Kine',
        'Vira',
        'Lumi',
    ];

    /**
     * Fictional pharmaceutical manufacturers (strictly non-existent entities).
     *
     * @var array<int, string>
     */
    public const MANUFACTURERS = [
        'MedCore Laboratories',
        'Solis BioPharma',
        'Aurelia Pharma Inc.',
        'Virex Pharmaceuticals',
        'Nordic Health Labs',
        'CuraNova Therapeutics',
        'Helios Life Sciences',
        'Veritas Healthcare Corp.',
        'Lumina Medical Industries',
        'Kinetix Pharma Group',
        'Alderbrook BioLabs',
        'Meridian Clinical Pharma',
        'Crestline Pharmaceuticals',
        'Oakhaven Health Systems',
        'Halcyon Therapeutics',
    ];

    /**
     * Standard dispensing classifications.
     *
     * @var array<int, 'OTC'|'Rx'>
     */
    public const PRESCRIPTION_TYPES = [
        'OTC',
        'Rx',
    ];

    /**
     * Standard storage instructions.
     *
     * @var array<int, string>
     */
    public const STORAGE_CONDITIONS = [
        'Store below 25°C',
        'Store below 30°C',
        'Store in a cool, dry place',
        'Refrigerate at 2°C–8°C',
        'Protect from light and moisture',
        'Do not freeze',
    ];

    /**
     * Returns all curated INN medicine entries with a generalized static-analysis type.
     *
     * @return non-empty-list<MedicineEntry>
     */
    public static function medicines(): array
    {
        return self::MEDICINES;
    }
}
