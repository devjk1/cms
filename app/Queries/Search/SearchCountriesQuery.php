<?php

namespace App\Queries\Search;

use App\Models\Country;

class SearchCountriesQuery
{
    public function execute(?string $search)
    {
        if ($search) {
            return Country::where(
                'name',
                'LIKE',
                "%{$search}%"
            );
        }
        return Country::query();
    }
}
