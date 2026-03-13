<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InstallCleanSeeder extends Seeder
{
    /**
     * Run the database seeds.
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
        ]);
    }
}
