<?php

namespace Database\Seeders;

use App\Models\PartStyle;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PartStyleSeeder extends Seeder
{
    public function run(): void
    {
        $partStyles = [
            [
                'name' => 'default',
                'created_at' => now(),
            ],
        ];
        PartStyle::insert($partStyles);
    }
}
