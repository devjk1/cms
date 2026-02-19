<?php

namespace App\Queries\Search;

use App\Models\Publisher;

class SearchPublishersQuery
{
    public function execute(?string $search)
    {
        if ($search) {
            return Publisher::where(
                'name',
                'LIKE',
                "%{$search}%",
            );
        }
        return Publisher::query();
    }
}
