<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Safe to run more than once: every seeder uses updateOrCreate.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            ServiceCatalogSeeder::class,
            IndustrySeeder::class,
            ProjectCategorySeeder::class,
            LocationSeeder::class,
            BrandSeeder::class,
            StatisticSeeder::class,
        ]);
    }
}
