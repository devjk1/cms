<?php

namespace Database\Seeders;

use App\Models\PartType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PartTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $partTypes = [
            [
                'name' => 'default',
                'created_at' => now(),
            ],
            [
                'name' => 'list',
                'created_at' => now(),
            ],
            [
                'name' => 'audio',
                'created_at' => now(),
            ],
            [
                'name' => 'pdf',
                'created_at' => now(),
            ],
            [
                'name' => 'image',
                'created_at' => now(),
            ],
            [
                'name' => 'contact',
                'created_at' => now(),
            ],
            [
                'name' => 'figure',
                'created_at' => now(),
            ],
        ];
        PartType::insert($partTypes);
    }
}
