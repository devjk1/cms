<?php

namespace App\Queries\Search;

use App\Models\Source;

class SearchSourcesQuery
{
    public function execute(?string $search)
    {
        if ($search) {
            return Source::where(
                'name',
                'LIKE',
                "%{$search}%",
            );
        }
        return Source::query();
    }
}
