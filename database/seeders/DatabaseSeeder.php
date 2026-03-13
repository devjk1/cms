<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            UserSeeder::class,
            PartTypeSeeder::class,
            SourceTypeSeeder::class,
            SourceStatusSeeder::class,
            PartStyleSeeder::class,

            StateSeeder::class,
            CountrySeeder::class,

            TestDatabaseSeeder::class,
        ]);
    }
}
