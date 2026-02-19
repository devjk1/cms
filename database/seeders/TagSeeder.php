<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            [ 'name' => 'apples', 'created_at' => now() ],
            [ 'name' => 'berries', 'created_at' => now() ],
            [ 'name' => 'cherries', 'created_at' => now() ],
            [ 'name' => 'donuts', 'created_at' => now() ],
        ];
        Tag::insert($tags);
    }
}
