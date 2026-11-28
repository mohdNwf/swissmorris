<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            RolesAndPermissionsSeeder::class,
            CurrencySeeder::class,
            AttributeSeeder::class,
            CommonCmsSeeder::class,
            LegalDocumentSeeder::class,
            HomeCmsSeeder::class,
            ProductCmsSeeder::class,
            BlogCmsSeeder::class,
            ContactUsCmsSeeder::class,
            DemoContentSeeder::class,
        ]);
    }
}
