<?php

namespace App\Queries\Search;

use App\Models\Conference;

class SearchConferencesQuery
{
    public function execute(?string $search)
    {
        if ($search) {
            return Conference::where(
                'name',
                'LIKE',
                "%{$search}%",
            );
        }
        return Conference::query();
    }
}
