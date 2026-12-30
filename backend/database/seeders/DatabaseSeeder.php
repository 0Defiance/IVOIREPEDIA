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
            CategorySeeder::class,
            DevAdminSeeder::class,
            PublicContentSeeder::class,
            PersonalitiesSeeder::class,
            CityArticleSeeder::class,
            TerritoryArticleSeeder::class,
        ]);
    }
}
