<?php

namespace Database\Seeders;

use App\Models\State;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $states = [
            [
                'name' => 'AL',
                'created_at' => now(),
            ],
            [
                'name' => 'AK',
                'created_at' => now(),
            ],
            [
                'name' => 'AZ',
                'created_at' => now(),
            ],
            [
                'name' => 'AR',
                'created_at' => now(),
            ],
            [
                'name' => 'CA',
                'created_at' => now(),
            ],
            [
                'name' => 'CO',
                'created_at' => now(),
            ],
            [
                'name' => 'CT',
                'created_at' => now(),
            ],
            [
                'name' => 'DC',
                'created_at' => now(),
            ],
            [
                'name' => 'DE',
                'created_at' => now(),
            ],
            [
                'name' => 'FL',
                'created_at' => now(),
            ],
            [
                'name' => 'GA',
                'created_at' => now(),
            ],
            [
                'name' => 'HI',
                'created_at' => now(),
            ],
            [
                'name' => 'ID',
                'created_at' => now(),
            ],
            [
                'name' => 'IL',
                'created_at' => now(),
            ],
            [
                'name' => 'IN',
                'created_at' => now(),
            ],
            [
                'name' => 'IA',
                'created_at' => now(),
            ],
            [
                'name' => 'KS',
                'created_at' => now(),
            ],
            [
                'name' => 'KY',
                'created_at' => now(),
            ],
            [
                'name' => 'LA',
                'created_at' => now(),
            ],
            [
                'name' => 'ME',
                'created_at' => now(),
            ],
            [
                'name' => 'MD',
                'created_at' => now(),
            ],
            [
                'name' => 'MA',
                'created_at' => now(),
            ],
            [
                'name' => 'MI',
                'created_at' => now(),
            ],
            [
                'name' => 'MN',
                'created_at' => now(),
            ],
            [
                'name' => 'MS',
                'created_at' => now(),
            ],
            [
                'name' => 'MO',
                'created_at' => now(),
            ],
            [
                'name' => 'MT',
                'created_at' => now(),
            ],
            [
                'name' => 'NE',
                'created_at' => now(),
            ],
            [
                'name' => 'NV',
                'created_at' => now(),
            ],
            [
                'name' => 'NH',
                'created_at' => now(),
            ],
            [
                'name' => 'NJ',
                'created_at' => now(),
            ],
            [
                'name' => 'NM',
                'created_at' => now(),
            ],
            [
                'name' => 'NY',
                'created_at' => now(),
            ],
            [
                'name' => 'NC',
                'created_at' => now(),
            ],
            [
                'name' => 'ND',
                'created_at' => now(),
            ],
            [
                'name' => 'OH',
                'created_at' => now(),
            ],
            [
                'name' => 'OK',
                'created_at' => now(),
            ],
            [
                'name' => 'OR',
                'created_at' => now(),
            ],
            [
                'name' => 'PA',
                'created_at' => now(),
            ],
            [
                'name' => 'RI',
                'created_at' => now(),
            ],
            [
                'name' => 'SC',
                'created_at' => now(),
            ],
            [
                'name' => 'SD',
                'created_at' => now(),
            ],
            [
                'name' => 'TN',
                'created_at' => now(),
            ],
            [
                'name' => 'TX',
                'created_at' => now(),
            ],
            [
                'name' => 'UT',
                'created_at' => now(),
            ],
            [
                'name' => 'VT',
                'created_at' => now(),
            ],
            [
                'name' => 'VA',
                'created_at' => now(),
            ],
            [
                'name' => 'WA',
                'created_at' => now(),
            ],
            [
                'name' => 'WV',
                'created_at' => now(),
            ],
            [
                'name' => 'WI',
                'created_at' => now(),
            ],
            [
                'name' => 'WY',
                'created_at' => now(),
            ],
        ];

        State::insert($states);
    }
}
