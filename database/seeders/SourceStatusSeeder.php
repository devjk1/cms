<?php

namespace Database\Seeders;

use App\Models\SourceStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SourceStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sourceStatuses = [
            [
                'name' => 'masters',
                'created_at' => now(),
            ],
            [
                'name' => 'phd',
                'created_at' => now(),
            ],
            [
                'name' => 'thesis',
                'created_at' => now(),
            ],
            [
                'name' => 'dissertation',
                'created_at' => now(),
            ],
            [
                'name' => 'submitted for publication',
                'created_at' => now(),
            ],
            [
                'name' => 'to be published',
                'created_at' => now(),
            ],
            [
                'name' => 'early access',
                'created_at' => now(),
            ],
            [
                'name' => 'unpublished',
                'created_at' => now(),
            ],
            [
                'name' => 'private communication',
                'created_at' => now(),
            ],
        ];

        SourceStatus::insert($sourceStatuses);
    }
}
