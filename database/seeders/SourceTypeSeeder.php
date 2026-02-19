<?php

namespace Database\Seeders;

use App\Models\SourceType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SourceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sourceTypes = [
            [
                'name' => 'Book',
                'created_at' => now(),
            ],
            [
                'name' => 'Conference Presentation',
                'created_at' => now(),
            ],
            [
                'name' => 'Conference Proceedings',
                'created_at' => now(),
            ],
            [
                'name' => 'Course',
                'created_at' => now(),
            ],
            [
                'name' => 'Dataset',
                'created_at' => now(),
            ],
            [
                'name' => 'Handbook',
                'created_at' => now(),
            ],
            [
                'name' => 'Lecture',
                'created_at' => now(),
            ],
            [
                'name' => 'Legal',
                'created_at' => now(),
            ],
            [
                'name' => 'News Article',
                'created_at' => now(),
            ],
            [
                'name' => 'Online Video',
                'created_at' => now(),
            ],
            [
                'name' => 'Patent',
                'created_at' => now(),
            ],
            [
                'name' => 'Periodical',
                'created_at' => now(),
            ],
            [
                'name' => 'Report',
                'created_at' => now(),
            ],
            [
                'name' => 'Software',
                'created_at' => now(),
            ],
            [
                'name' => 'Standard',
                'created_at' => now(),
            ],
            [
                'name' => 'Thesis',
                'created_at' => now(),
            ],
            [
                'name' => 'US Govt Doc',
                'created_at' => now(),
            ],
            [
                'name' => 'Unpublished',
                'created_at' => now(),
            ],
            [
                'name' => 'Website',
                'created_at' => now(),
            ],
        ];

        SourceType::insert($sourceTypes);
    }
}
