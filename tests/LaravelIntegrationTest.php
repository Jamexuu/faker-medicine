<?php

declare(strict_types=1);

namespace Jamexuu\FakerMedicine\Tests;

use Faker\Factory;
use Faker\Generator;
use Jamexuu\FakerMedicine\MedicineFakerServiceProvider;
use Jamexuu\FakerMedicine\MedicineProvider;
use Orchestra\Testbench\TestCase;

final class LaravelIntegrationTest extends TestCase
{
    /**
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            MedicineFakerServiceProvider::class,
        ];
    }

    public function test_global_fake_helper_exposes_medicine_methods(): void
    {
        $generic = fake()->genericName();
        $record = fake()->medicine();

        $this->assertIsString($generic);
        $this->assertNotEmpty($generic);
        $this->assertIsArray($record);
        $this->assertArrayHasKey('generic_name', $record);
        $this->assertArrayHasKey('dosage_form', $record);
        $this->assertArrayHasKey('strength', $record);
        $this->assertArrayHasKey('barcode', $record);
    }

    public function test_fake_helper_with_custom_locale_exposes_medicine_methods(): void
    {
        $generic = fake('en_GB')->genericName();

        $this->assertIsString($generic);
        $this->assertNotEmpty($generic);
    }

    public function test_container_resolved_faker_generator_has_provider_registered_once(): void
    {
        $faker = $this->app->make(Generator::class);

        $this->assertNotEmpty($faker->genericName());
        $this->assertNotEmpty($faker->medicineBatchNumber());

        $medicineProviders = array_filter(
            $faker->getProviders(),
            static fn (object $provider): bool => $provider instanceof MedicineProvider
        );

        $this->assertCount(1, $medicineProviders);
    }

    public function test_provider_attaches_to_already_resolved_locale_generator(): void
    {
        $localeAbstract = Generator::class . ':en_PH';
        $this->app['config']->set('app.faker_locale', 'en_PH');

        $alreadyResolved = Factory::create('en_PH');
        $this->app->instance($localeAbstract, $alreadyResolved);

        $provider = new MedicineFakerServiceProvider($this->app);
        $provider->register();

        $this->assertNotEmpty($alreadyResolved->genericName());
    }
}
