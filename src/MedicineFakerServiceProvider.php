<?php

declare(strict_types=1);

namespace Jamexuu\FakerMedicine;

use Faker\Generator;
use Illuminate\Support\ServiceProvider;

/**
 * Auto-discovered Laravel ServiceProvider that attaches MedicineProvider
 * to every resolved Faker\Generator instance (including fake() and factories).
 */
class MedicineFakerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->afterResolving(Generator::class, function (Generator $faker): void {
            $this->registerProvider($faker);
        });

        $abstracts = [Generator::class, Generator::class . ':en_US'];

        if ($this->app->bound('config')) {
            /** @var mixed $locale */
            $locale = $this->app->make('config')->get('app.faker_locale');

            if (is_string($locale) && $locale !== '') {
                $abstracts[] = Generator::class . ':' . $locale;
            }
        }

        foreach (array_unique($abstracts) as $abstract) {
            if ($this->app->resolved($abstract)) {
                $faker = $this->app->make($abstract);

                if ($faker instanceof Generator) {
                    $this->registerProvider($faker);
                }
            }
        }
    }

    private function registerProvider(Generator $faker): void
    {
        foreach ($faker->getProviders() as $provider) {
            if ($provider instanceof MedicineProvider) {
                return;
            }
        }

        $faker->addProvider(new MedicineProvider($faker));
    }
}
